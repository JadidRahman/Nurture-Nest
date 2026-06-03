<?php
require_once __DIR__ . '/auth.php';
require_role(['admin','super_admin']); // staff can't access

// ================== DB CONFIG (same as eip.php) ==================
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'eip'; // your DB name

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) {
  die('Database connection failed: ' . $mysqli->connect_error);
}

// ================== HELPERS ==================
function h($v)
{
  return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}
function postv($k)
{
  return isset($_POST[$k]) ? trim($_POST[$k]) : '';
}
function calc_age($dob)
{
  if (!$dob)
    return '';
  try {
    $d = new DateTime($dob);
    $now = new DateTime();
    $diff = $now->diff($d);
    return $diff->y . 'y ' . $diff->m . 'm';
  } catch (Exception $e) {
    return '';
  }
}

/** Age bucket label (same logic as dashboard) */
function age_bucket_label($dob){
  if(!$dob || $dob === '0000-00-00') return '';
  try{
    $y = (int)(new DateTime($dob))->diff(new DateTime())->y;
    if($y < 3) return 'Under 3';
    if($y >= 3 && $y <= 4) return '3-4';
    if($y >= 5 && $y <= 6) return '5-6';
    return 'Above 6';
  }catch(Exception $e){
    return '';
  }
}

/**
 * Handle photo upload while editing.
 * - If no new file uploaded: keep existing path.
 * - If new file uploaded and valid: save & return new relative path.
 */
function eip_handle_upload_edit($fieldName, $uploadRoot, $existingPath)
{
  if (
    !isset($_FILES[$fieldName]) ||
    $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE ||
    $_FILES[$fieldName]['name'] === ''
  ) {
    // no new file => keep existing
    return $existingPath;
  }

  $file = $_FILES[$fieldName];

  if ($file['error'] !== UPLOAD_ERR_OK) {
    // error in upload => keep existing
    return $existingPath;
  }

  $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, $allowedExt, true)) {
    // invalid ext => keep existing
    return $existingPath;
  }

  if (!is_dir($uploadRoot)) {
    @mkdir($uploadRoot, 0775, true);
  }

  try {
    $safeName = $fieldName . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
  } catch (Exception $e) {
    $safeName = $fieldName . '_' . date('YmdHis') . '_' . uniqid() . '.' . $ext;
  }

  $targetFs = rtrim($uploadRoot, '/\\') . DIRECTORY_SEPARATOR . $safeName;

  if (!move_uploaded_file($file['tmp_name'], $targetFs)) {
    // move failed => keep existing
    return $existingPath;
  }

  return 'uploads/eip/' . $safeName;
}

$flash_success = '';
$flash_error = '';
$updated_id = 0;

// ================== HANDLE EDIT / DELETE ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

  // preserve filters when reloading
  $from = postv('from');
  $to = postv('to');

  if ($action === 'delete' && $id > 0) {
    $stmt = $mysqli->prepare("DELETE FROM eip_applications WHERE id = ?");
    if ($stmt) {
      $stmt->bind_param('i', $id);
      if ($stmt->execute()) {
        $flash_success = 'One application has been deleted.';
      } else {
        $flash_error = 'Failed to delete application. Please try again.';
      }
      $stmt->close();
    } else {
      $flash_error = 'Failed to prepare delete statement.';
    }
  } elseif ($action === 'edit' && $id > 0) {

    // ===== FULL EDIT (ALL REQUIRED FIELDS + PHOTOS) =====
    $student_name = postv('student_name');
    $dob = postv('dob');
    $mother_name = postv('mother_name');
    $father_name = postv('father_name');
    $address = postv('address');
    $emergency_contact = postv('emergency_contact');

    if ($student_name === '' || $dob === '' || $mother_name === '' || $father_name === '' || $address === '' || $emergency_contact === '') {
      $flash_error = 'Please fill in all required fields (marked with *).';
    } else {
      // Fetch existing photo paths
      $existing = [
        'photo_father' => '',
        'photo_mother' => '',
        'photo_student' => '',
      ];
      $stmt = $mysqli->prepare("SELECT photo_father, photo_mother, photo_student FROM eip_applications WHERE id = ?");
      if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $row = $res->fetch_assoc()) {
          $existing = $row;
        }
        if ($res)
          $res->free();
        $stmt->close();
      }

      // Other fields
      $id_no = postv('id_no');
      $blood_group = postv('blood_group');
      $approved_service = postv('approved_service');
      $religion = postv('religion');
      $previous_service = postv('previous_service');
      $previous_org = postv('previous_org');
      $health_status = postv('health_status');
      $acute_problem = postv('acute_problem');
      $diagnosis_form = postv('diagnosis_form');
      $diagnosis_org = postv('diagnosis_org');
      $sibling_bpcl = postv('sibling_bpcl') ?: 'No';
      $sibling_name = postv('sibling_name');
      $fhpi = postv('fhpi');

      $father_occupation = postv('father_occupation');
      $father_employment = postv('father_employment');
      $father_phone = postv('father_phone');
      $mother_occupation = postv('mother_occupation');
      $mother_employment = postv('mother_employment');
      $mother_phone = postv('mother_phone');

      $admission_date = postv('admission_date');
      $duration = postv('duration');
      $referred_from = postv('referred_from');
      $shift = postv('shift');

      $declaration = isset($_POST['declaration']) ? 1 : 0;

      // Photos (re-upload or keep existing)
      $uploadRoot = __DIR__ . '/uploads/eip/';
      $photo_father = eip_handle_upload_edit('photo_father', $uploadRoot, $existing['photo_father'] ?? '');
      $photo_mother = eip_handle_upload_edit('photo_mother', $uploadRoot, $existing['photo_mother'] ?? '');
      $photo_student = eip_handle_upload_edit('photo_student', $uploadRoot, $existing['photo_student'] ?? '');

      $sql = "UPDATE eip_applications SET
                id_no = ?,
                student_name = ?,
                dob = ?,
                blood_group = ?,
                approved_service = ?,
                religion = ?,
                previous_service = ?,
                previous_org = ?,
                health_status = ?,
                acute_problem = ?,
                diagnosis_form = ?,
                diagnosis_org = ?,
                sibling_bpcl = ?,
                sibling_name = ?,
                fhpi = ?,
                mother_name = ?,
                father_name = ?,
                father_occupation = ?,
                father_employment = ?,
                father_phone = ?,
                mother_occupation = ?,
                mother_employment = ?,
                mother_phone = ?,
                address = ?,
                emergency_contact = ?,
                admission_date = ?,
                duration = ?,
                referred_from = ?,
                shift = ?,
                declaration = ?,
                photo_father = ?,
                photo_mother = ?,
                photo_student = ?
              WHERE id = ?";

      $stmt = $mysqli->prepare($sql);
      if ($stmt) {
        $types = str_repeat('s', 33) . 'i'; // 33 string params + 1 int (id)
        $stmt->bind_param(
          $types,
          $id_no,
          $student_name,
          $dob,
          $blood_group,
          $approved_service,
          $religion,
          $previous_service,
          $previous_org,
          $health_status,
          $acute_problem,
          $diagnosis_form,
          $diagnosis_org,
          $sibling_bpcl,
          $sibling_name,
          $fhpi,
          $mother_name,
          $father_name,
          $father_occupation,
          $father_employment,
          $father_phone,
          $mother_occupation,
          $mother_employment,
          $mother_phone,
          $address,
          $emergency_contact,
          $admission_date,
          $duration,
          $referred_from,
          $shift,
          $declaration,
          $photo_father,
          $photo_mother,
          $photo_student,
          $id
        );
        if ($stmt->execute()) {
          $flash_success = 'Application updated successfully.';
          $updated_id = $id;
        } else {
          $flash_error = 'Failed to update application. Please try again.';
        }
        $stmt->close();
      } else {
        $flash_error = 'Failed to prepare update statement.';
      }
    }
  }
}

// ================== DATE FILTER INPUTS (GET or POST) ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $from = postv('from');
  $to = postv('to');
} else {
  $from = isset($_GET['from']) ? trim($_GET['from']) : '';
  $to = isset($_GET['to']) ? trim($_GET['to']) : '';
}

// ================== HINT SEARCH (from dashboard) ==================
// hint format examples: service:Speech, shift:Morning, month:2025-11, age:3-4, sibling:Yes, gender:Male
$hintRaw = '';
$hintType = '';
$hintValue = '';
$hintPrefill = '';

if (isset($_GET['hint'])) {
  $hintRaw = trim((string)$_GET['hint']);
  if (strpos($hintRaw, ':') !== false) {
    [$hintType, $hintValue] = explode(':', $hintRaw, 2);
    $hintType = trim($hintType);
    $hintValue = trim($hintValue);
  }
  $hintPrefill = $hintValue !== '' ? $hintValue : $hintRaw;
}

// ================== FETCH APPLICATIONS (with optional date filter) ==================
$rows = [];
$hasDateFilter = ($from !== '' || $to !== '');

if ($hasDateFilter) {
  $sql = "SELECT * FROM eip_applications WHERE 1";
  if ($from !== '') {
    $sql .= " AND admission_date >= ?";
  }
  if ($to !== '') {
    $sql .= " AND admission_date <= ?";
  }
  $sql .= " ORDER BY id DESC";

  $stmt = $mysqli->prepare($sql);
  if ($from !== '' && $to !== '') {
    $stmt->bind_param('ss', $from, $to);
  } elseif ($from !== '') {
    $stmt->bind_param('s', $from);
  } else {
    $stmt->bind_param('s', $to);
  }
  $stmt->execute();
  $res = $stmt->get_result();
  if ($res) {
    while ($r = $res->fetch_assoc()) {
      $rows[] = $r;
    }
    $res->free();
  }
  $stmt->close();
} else {
  $sql = "SELECT * FROM eip_applications ORDER BY id DESC";
  $res = $mysqli->query($sql);
  if ($res) {
    while ($r = $res->fetch_assoc()) {
      $rows[] = $r;
    }
    $res->free();
  }
}

// ================== CSV EXPORT (respects current date filter) ==================
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="eip_applications_' . date('Ymd_His') . '.csv"');

  $out = fopen('php://output', 'w');

  fputcsv($out, [
    'DB ID',
    'Form ID No',
    'Student Name',
    'DOB',
    'Age',
    'Blood Group',
    'Approved Service',
    'Religion',
    'Previous Service',
    'Previous Organization',
    'Health Status / Surgery',
    'Acute Problem',
    'Diagnosis / Condition',
    'Diagnosis Organization',
    'Sibling in BPCL',
    'Sibling Name',
    'Mother Name',
    'Father Name',
    'Father Occupation',
    'Father Employment',
    'Father Phone',
    'Mother Occupation',
    'Mother Employment',
    'Mother Phone',
    'Address',
    'Emergency Contact',
    'Admission Date',
    'Duration',
    'Referred From',
    'Shift',
    'Declaration (1=yes)',
    'Photo Father',
    'Photo Mother',
    'Photo Student'
  ]);

  foreach ($rows as $r) {
    fputcsv($out, [
      $r['id'] ?? '',
      $r['id_no'] ?? '',
      $r['student_name'] ?? '',
      $r['dob'] ?? '',
      calc_age($r['dob'] ?? ''),
      $r['blood_group'] ?? '',
      $r['approved_service'] ?? '',
      $r['religion'] ?? '',
      $r['previous_service'] ?? '',
      $r['previous_org'] ?? '',
      $r['health_status'] ?? '',
      $r['acute_problem'] ?? '',
      $r['diagnosis_form'] ?? '',
      $r['diagnosis_org'] ?? '',
      $r['sibling_bpcl'] ?? '',
      $r['sibling_name'] ?? '',
      $r['mother_name'] ?? '',
      $r['father_name'] ?? '',
      $r['father_occupation'] ?? '',
      $r['father_employment'] ?? '',
      $r['father_phone'] ?? '',
      $r['mother_occupation'] ?? '',
      $r['mother_employment'] ?? '',
      $r['mother_phone'] ?? '',
      $r['address'] ?? '',
      $r['emergency_contact'] ?? '',
      $r['admission_date'] ?? '',
      $r['duration'] ?? '',
      $r['referred_from'] ?? '',
      $r['shift'] ?? '',
      $r['declaration'] ?? '',
      $r['photo_father'] ?? '',
      $r['photo_mother'] ?? '',
      $r['photo_student'] ?? ''
    ]);
  }

  fclose($out);
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Nurture Nest – EIP Applications</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" />
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --nn-primary: rgb(241, 114, 82);
      --nn-primary-alt: rgb(60, 143, 73);
      --nn-primary-soft: rgba(241, 114, 82, 0.08);
      --nn-deep: #1a2040;
      --nn-muted: #6b7084;
      --nn-border: rgba(255, 255, 255, 0.6);
      --nn-success-soft: rgba(46, 204, 113, 0.12);
      --nn-danger-soft: rgba(231, 76, 60, 0.1);
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: "Poppins", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background: radial-gradient(circle at top left, #ffe8f3 0, #f5f7ff 30%, #eef3ff 60%, #fefeff 100%);
      min-height: 100vh;
      color: #22253b;
    }

    .nn-wrapper {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .nn-header {
      padding: 1rem 0;
    }

    .nn-brand {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .nn-brand img {
      height: 60px;
      width: auto;
    }

    .nn-brand-title {
      font-size: 0.95rem;
      line-height: 1.2;
      font-weight: 500;
      color: var(--nn-deep);
    }

    .nn-tagline {
      font-size: 0.75rem;
      color: var(--nn-muted);
    }

    .nn-back-link a {
      font-size: 0.85rem;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      color: var(--nn-muted);
      text-decoration: none;
    }

    .nn-back-link a:hover {
      color: var(--nn-primary);
    }

    .nn-main {
      flex: 1;
      padding-bottom: 3rem;
    }

    .nn-shell {
      max-width: 1120px;
      margin: 0 auto;
    }

    .nn-page-sub {
      font-size: 0.9rem;
      color: var(--nn-muted);
    }

    .nn-stats-card {
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.96);
      border: 1px solid var(--nn-border);
      box-shadow: 0 16px 40px rgba(16, 24, 48, 0.15);
      padding: 1.4rem 1.2rem 1.6rem;
      margin-bottom: 1.5rem;
      backdrop-filter: blur(18px);
    }

    .nn-stat-pill {
      font-size: 0.8rem;
      padding: 0.35rem 0.8rem;
      border-radius: 999px;
      background: #f5f6fb;
      color: var(--nn-muted);
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      margin-right: 0.35rem;
    }

    .nn-stat-pill i {
      color: var(--nn-primary);
    }

    .nn-search-input {
      border-radius: 999px;
      padding-left: 2.4rem;
      font-size: 0.9rem;
    }

    .nn-search-wrap {
      position: relative;
    }

    .nn-search-wrap i {
      position: absolute;
      left: 0.9rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--nn-muted);
      font-size: 0.9rem;
    }

    .nn-filter-label {
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--nn-muted);
      text-transform: uppercase;
      letter-spacing: 0.08em;
      margin-bottom: 0.15rem;
    }

    .nn-filter-input {
      border-radius: 999px;
      font-size: 0.85rem;
      border-color: rgba(15, 23, 42, 0.1);
    }

    .nn-filter-input:focus {
      border-color: var(--nn-primary);
      box-shadow: 0 0 0 0.14rem rgba(241, 114, 82, 0.25);
    }

    .btn-filter-apply {
      border-radius: 999px;
      font-size: 0.82rem;
      font-weight: 600;
      padding-inline: 1.1rem;
      background: linear-gradient(135deg, var(--nn-primary), var(--nn-primary-alt));
      border: none;
      color: #fff;
    }

    .btn-filter-apply i {
      color: #fff;
    }

    .btn-filter-apply:hover {
      color: #fff;
      filter: brightness(1.03);
    }

    .btn-filter-clear,
    .btn-export {
      border-radius: 999px;
      font-size: 0.82rem;
      font-weight: 500;
      padding-inline: 1.1rem;
    }

    .btn-export {
      background: var(--nn-primary-alt);
      border-color: var(--nn-primary-alt);
      color: #fff;
    }

    .btn-export i {
      color: #fff;
    }

    .btn-export:hover {
      background: #347953;
      border-color: #347953;
      color: #fff;
    }

    .nn-detail-small {
      font-size: 0.75rem;
      color: var(--nn-muted);
    }

    .nn-card {
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.98);
      border: 1px solid rgba(15, 23, 42, 0.08);
      box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12);
      padding: 1.25rem 1.25rem 1.05rem;
      margin-bottom: 1.1rem;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .nn-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16);
    }

    .nn-card-header {
      display: flex;
      justify-content: space-between;
      gap: 0.75rem;
      align-items: flex-start;
      margin-bottom: 0.45rem;
    }

    .nn-child-name {
      font-weight: 600;
      font-size: 1.05rem;
      color: var(--nn-deep);
    }

    .nn-id-badge {
      font-size: 0.75rem;
      border-radius: 999px;
      padding: 0.2rem 0.65rem;
      background: #f5f6fb;
      color: var(--nn-muted);
    }

    .nn-badges-row {
      display: flex;
      flex-wrap: wrap;
      gap: 0.35rem;
      margin-bottom: 0.45rem;
    }

    .nn-badge-soft {
      font-size: 0.75rem;
      border-radius: 999px;
      padding: 0.22rem 0.6rem;
      background: #f5f6fb;
      color: var(--nn-muted);
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
    }

    .nn-badge-soft i {
      font-size: 0.75rem;
      color: var(--nn-primary);
    }

    .nn-badge-yes {
      background: var(--nn-success-soft);
      color: #198754;
    }

    .nn-badge-no {
      background: var(--nn-danger-soft);
      color: #c0392b;
    }

    .nn-meta {
      font-size: 0.78rem;
      color: var(--nn-muted);
    }

    .nn-meta strong {
      color: #4a4e63;
      font-weight: 600;
    }

    .nn-meta span+span {
      margin-left: 1rem;
    }

    .nn-card-actions .btn-sm {
      font-size: 0.8rem;
      border-radius: 999px;
    }

    .nn-photo-thumb {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      object-fit: cover;
      border: 1px solid rgba(15, 23, 42, 0.18);
      background: #f3f4f8;
    }

    .nn-photo-thumb.empty {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.7rem;
      color: var(--nn-muted);
    }

    .offcanvas.nn-detail {
      max-width: 520px;
    }

    .nn-detail-header {
      background: linear-gradient(135deg, var(--nn-primary), var(--nn-primary-alt));
      color: #fff;
      border-bottom: none;
    }

    .nn-detail-header .nn-detail-small {
      color: rgba(255, 255, 255, 0.86);
    }

    .nn-detail-chip-row {
      margin-top: 0.35rem;
      display: flex;
      flex-wrap: wrap;
      gap: 0.25rem;
    }

    .nn-detail-chip {
      font-size: 0.7rem;
      border-radius: 999px;
      padding: 0.15rem 0.5rem;
      background: rgba(255, 255, 255, 0.18);
      color: #fff;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
    }

    .nn-detail-chip i {
      font-size: 0.7rem;
    }

    .nn-detail-section-title {
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      color: var(--nn-muted);
      margin-bottom: 0.15rem;
      margin-top: 0.75rem;
    }

    .nn-detail-rule {
      height: 1px;
      width: 100%;
      background: linear-gradient(to right, rgba(15, 23, 42, 0.16), transparent);
      margin-bottom: 0.45rem;
    }

    .nn-detail-label {
      font-size: 0.78rem;
      color: var(--nn-muted);
      margin-bottom: 0;
    }

    .nn-detail-value {
      font-size: 0.85rem;
      color: #22253b;
      font-weight: 500;
    }

    .nn-detail-row {
      margin-bottom: 0.45rem;
    }

    .nn-empty {
      margin-top: 2rem;
      text-align: center;
      color: var(--nn-muted);
      font-size: 0.92rem;
    }

    .nn-highlight {
      color: var(--nn-primary);
    }

    .nn-card-updated {
      box-shadow:
        0 0 0 2px rgba(46, 204, 113, 0.7),
        0 18px 40px rgba(15, 23, 42, 0.22);
      animation: nnGlowPulse 1.5s ease-out 2;
    }

    .nn-updated-pill {
      font-size: 0.7rem;
      border-radius: 999px;
      padding: 0.2rem 0.6rem;
      background: var(--nn-success-soft);
      color: #198754;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
    }

    @keyframes nnGlowPulse {
      0% {
        box-shadow:
          0 0 0 0 rgba(46, 204, 113, 0.8),
          0 18px 40px rgba(15, 23, 42, 0.22);
      }

      70% {
        box-shadow:
          0 0 0 9px rgba(46, 204, 113, 0),
          0 18px 40px rgba(15, 23, 42, 0.22);
      }

      100% {
        box-shadow:
          0 0 0 0 rgba(46, 204, 113, 0),
          0 12px 32px rgba(15, 23, 42, 0.12);
      }
    }

    /* ====== EDIT MODAL: SCROLLABLE CONTENT ====== */

    .modal.nn-modal-zoom .modal-dialog {
      transform: translateY(20px) scale(.96);
      opacity: 0;
      transition: transform 0.2s ease-out, opacity 0.2s ease-out;
    }

    .modal.nn-modal-zoom.show .modal-dialog {
      transform: translateY(0) scale(1);
      opacity: 1;
    }

    .nn-edit-modal {
      max-height: calc(100vh - 2rem);
      border-radius: 18px;
      overflow-y: auto;
      /* THIS is the scrollbar in the red area */
    }

    .nn-edit-modal .modal-header {
      border-bottom: none;
      background: linear-gradient(135deg, var(--nn-primary), var(--nn-primary-alt));
      color: #fff;
    }

    .nn-edit-modal .modal-body {
      background: #f7f7fb;
      padding-bottom: 1.25rem;
    }

    .nn-edit-modal .modal-footer {
      background: #ffffff;
      border-top: 1px solid rgba(15, 23, 42, 0.08);
      z-index: 5;
    }

    .nn-modal-pill {
      font-size: 0.7rem;
      border-radius: 999px;
      padding: 0.2rem 0.55rem;
      background: rgba(255, 255, 255, 0.18);
      color: #fff;
      margin-right: 0.35rem;
    }

    .nn-edit-section {
      border-radius: 12px;
      background: #ffffff;
      border: 1px solid rgba(15, 23, 42, 0.06);
      padding: 1rem;
      margin-bottom: 0.8rem;
    }

    .nn-edit-section-title {
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      color: var(--nn-muted);
      margin-bottom: 0.4rem;
    }
  </style>
</head>

<body>
  <div class="nn-wrapper">
    <!-- Header -->
    <header class="nn-header">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center gap-3">
          <div class="nn-brand">
            <img src="images/ATI_NN.png" alt="Nurture Nest Logo">
            <div>
              <div class="nn-brand-title">Nurture Nest – A Child Development Centre by BPCL</div>
              <div class="nn-tagline">Early Intervention Programme · Admin view</div>
            </div>
          </div>
          <div class="nn-back-link text-end">
            <a href="dashboard">
              <i class="fa-solid fa-arrow-left-long"></i>
              Back to Nurture Nest
            </a>
          </div>
        </div>
      </div>
    </header>

    <!-- Main -->
    <main class="nn-main">
      <div class="container nn-shell">

        <?php if ($flash_success): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-regular fa-circle-check me-1"></i><?= h($flash_success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php elseif ($flash_error): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-1"></i><?= h($flash_error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php endif; ?>

        <!-- Page header + stats + filters -->
        <div class="nn-stats-card">
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div>
              <h1 class="nn-title mb-1">
                EIP <span class="nn-highlight">Applications</span>
              </h1>
              <div class="nn-page-sub">
                Review all submitted enrolment forms. Search by child, parent, phone, ID or service.
              </div>
            </div>
            <div class="text-md-end">
              <div class="nn-stat-pill mb-1 mb-md-0">
                <i class="fa-solid fa-users"></i>
                Total applications: <strong><?= count($rows) ?></strong>
              </div>
            </div>
          </div>

          <div class="row g-3 align-items-center mb-2">
            <div class="col-md-6 nn-search-wrap">
              <i class="fa-solid fa-magnifying-glass"></i>
              <!-- UPDATED: prefill from hint, stripped -->
              <input type="text" id="searchInput" class="form-control nn-search-input"
                placeholder="Search by child name, ID, parents, contact, service..."
                value="<?= h($hintPrefill) ?>">
            </div>
            <div class="col-md-6 text-md-end">
              <span class="nn-detail-small">
                <i class="fa-regular fa-lightbulb me-1"></i>
                Tip: use the date range to focus on specific admission windows. Export respects filters.
              </span>
            </div>
          </div>

          <!-- Date range + CSV export -->
          <form method="get" class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
              <label class="nn-filter-label" for="from">Admission from</label>
              <input type="date" id="from" name="from" class="form-control nn-filter-input" value="<?= h($from) ?>">
            </div>
            <div class="col-6 col-md-3">
              <label class="nn-filter-label" for="to">Admission to</label>
              <input type="date" id="to" name="to" class="form-control nn-filter-input" value="<?= h($to) ?>">
            </div>
            <div class="col-12 col-md-3 d-flex flex-wrap gap-2 mt-2 mt-md-0">
              <button type="submit" class="btn btn-filter-apply w-100 w-md-auto">
                <i class="fa-solid fa-filter me-1"></i>Apply filter
              </button>
              <a href="eiplist" class="btn btn-outline-secondary btn-filter-clear w-100 w-md-auto">
                Clear
              </a>
            </div>
            <div class="col-12 col-md-3 text-md-end mt-2 mt-md-0">
              <button type="submit" name="export" value="csv" class="btn btn-export w-100 w-md-auto">
                <i class="fa-solid fa-file-csv me-1"></i>Export CSV
              </button>
            </div>
          </form>

          <?php if ($from || $to): ?>
            <div class="mt-2 nn-detail-small">
              <i class="fa-solid fa-filter-circle-check me-1"></i>
              Showing applications
              <?php if ($from): ?>from <strong><?= h($from) ?></strong><?php endif; ?>
              <?php if ($from && $to): ?>&nbsp;<?php endif; ?>
              <?php if ($to): ?>up to <strong><?= h($to) ?></strong><?php endif; ?>.
            </div>
          <?php endif; ?>
        </div>

        <!-- Cards list -->
        <div id="cardsContainer">
          <?php if (empty($rows)): ?>
            <div class="nn-empty">
              <i class="fa-regular fa-folder-open me-1"></i>
              No EIP applications found for the selected range.
            </div>
          <?php else: ?>
            <?php foreach ($rows as $row): ?>
              <?php
              $age = calc_age($row['dob'] ?? '');
              $ageBucket = age_bucket_label($row['dob'] ?? '');
              $sib = $row['sibling_bpcl'] ?? 'No';
              $hasSibling = (strtolower($sib) === 'yes');
              $service = $row['approved_service'] ?? '';
              $idNo = $row['id_no'] ?: ('#' . ($row['id'] ?? ''));
              $photoStudent = $row['photo_student'] ?? '';
              $rid = (int) $row['id'];
              $isUpdated = ($updated_id && $updated_id === $rid);
              $createdMonth = '';
              if(!empty($row['created_at'])){
                $createdMonth = date('Y-m', strtotime($row['created_at']));
              }

              // UPDATED: add ageBucket + createdMonth into searchable pool
              $searchPool = strtolower(
                ($row['student_name'] ?? '') . ' ' .
                ($row['id_no'] ?? '') . ' ' .
                ($row['mother_name'] ?? '') . ' ' .
                ($row['father_name'] ?? '') . ' ' .
                ($row['emergency_contact'] ?? '') . ' ' .
                ($row['approved_service'] ?? '') . ' ' .
                ($row['shift'] ?? '') . ' ' .
                ($row['sibling_bpcl'] ?? '') . ' ' .
                ($row['gender'] ?? '') . ' ' .
                ($ageBucket ? $ageBucket : '') . ' ' .
                ($createdMonth ? $createdMonth : '')
              );
              ?>
              <div class="nn-card<?= $isUpdated ? ' nn-card-updated' : '' ?>" data-search="<?= h($searchPool) ?>">
                <div class="nn-card-header">
                  <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                      <span class="nn-child-name"><?= h($row['student_name']) ?></span>
                      <span class="nn-id-badge">
                        <i class="fa-regular fa-id-card me-1"></i><?= h($idNo) ?>
                      </span>
                      <?php if ($isUpdated): ?>
                        <span class="nn-updated-pill">
                          <i class="fa-regular fa-circle-check"></i> Updated just now
                        </span>
                      <?php endif; ?>
                    </div>
                    <div class="nn-badges-row">
                      <?php if ($age): ?>
                        <span class="nn-badge-soft">
                          <i class="fa-solid fa-cake-candles"></i><?= h($age) ?>
                        </span>
                      <?php endif; ?>
                      <?php if (!empty($row['shift'])): ?>
                        <span class="nn-badge-soft">
                          <i class="fa-solid fa-clock"></i><?= h($row['shift']) ?> shift
                        </span>
                      <?php endif; ?>
                      <?php if (!empty($service)): ?>
                        <span class="nn-badge-soft">
                          <i class="fa-solid fa-puzzle-piece"></i><?= h($service) ?>
                        </span>
                      <?php endif; ?>
                      <span class="nn-badge-soft <?= $hasSibling ? 'nn-badge-yes' : 'nn-badge-no' ?>">
                        <i class="fa-solid fa-children"></i>
                        Sibling in BPCL: <?= $hasSibling ? 'Yes' : 'No' ?>
                      </span>
                    </div>
                  </div>
                  <div class="text-end">
                    <?php if ($photoStudent): ?>
                      <img src="<?= h($photoStudent) ?>" alt="Student photo" class="nn-photo-thumb">
                    <?php else: ?>
                      <div class="nn-photo-thumb empty">
                        <i class="fa-regular fa-image me-1"></i>No photo
                      </div>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                  <div class="nn-meta">
                    <span><strong>Parents:</strong>
                      <?= h($row['father_name']) ?> &amp; <?= h($row['mother_name']) ?>
                    </span>
                    <?php if (!empty($row['emergency_contact'])): ?>
                      <span><strong>Emergency:</strong> <?= h($row['emergency_contact']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($row['admission_date'])): ?>
                      <span><strong>Admission:</strong> <?= h($row['admission_date']) ?></span>
                    <?php endif; ?>
                  </div>
                  <div class="nn-card-actions text-md-end d-flex flex-wrap gap-2">
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="offcanvas"
                      data-bs-target="#details<?= $rid ?>">
                      <i class="fa-regular fa-eye me-1"></i>Details
                    </button>

                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal"
                      data-bs-target="#editModal<?= $rid ?>">
                      <i class="fa-regular fa-pen-to-square me-1"></i>Edit
                    </button>

                    <form method="post" class="d-inline" onsubmit="return confirm('Delete this application permanently?');">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $rid ?>">
                      <input type="hidden" name="from" value="<?= h($from) ?>">
                      <input type="hidden" name="to" value="<?= h($to) ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="fa-regular fa-trash-can me-1"></i>Delete
                      </button>
                    </form>
                  </div>
                </div>
              </div>

              <!-- Detail offcanvas (read-only) -->
              <div class="offcanvas offcanvas-end nn-detail" tabindex="-1" id="details<?= $rid ?>">
                <div class="offcanvas-header nn-detail-header">
                  <div>
                    <h5 class="offcanvas-title mb-0"><?= h($row['student_name']) ?></h5>
                    <div class="nn-detail-small">
                      ID: <?= h($idNo) ?> · DOB: <?= h($row['dob']) ?>
                      <?php if ($age): ?> (<?= h($age) ?>)<?php endif; ?>
                    </div>
                    <div class="nn-detail-chip-row">
                      <?php if ($row['shift']): ?>
                        <span class="nn-detail-chip"><i class="fa-solid fa-clock"></i><?= h($row['shift']) ?> shift</span>
                      <?php endif; ?>
                      <?php if ($service): ?>
                        <span class="nn-detail-chip"><i class="fa-solid fa-puzzle-piece"></i><?= h($service) ?></span>
                      <?php endif; ?>
                      <span class="nn-detail-chip">
                        <i class="fa-solid fa-children"></i><?= $hasSibling ? 'Sibling in BPCL' : 'No sibling in BPCL' ?>
                      </span>
                    </div>
                  </div>
                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                  <!-- Photos -->
                  <div class="nn-detail-section-title">Photographs</div>
                  <div class="nn-detail-rule"></div>
                  <div class="d-flex flex-wrap gap-2 mb-2">
                    <?php
                    $photos = [
                      'Father' => $row['photo_father'] ?? '',
                      'Mother' => $row['photo_mother'] ?? '',
                      'Student' => $row['photo_student'] ?? '',
                    ];
                    ?>
                    <?php foreach ($photos as $label => $path): ?>
                      <div class="text-center">
                        <?php if ($path): ?>
                          <img src="<?= h($path) ?>" alt="<?= h($label) ?> photo" class="nn-photo-thumb mb-1">
                          <div class="nn-detail-small"><?= h($label) ?></div>
                        <?php else: ?>
                          <div class="nn-photo-thumb empty mb-1">
                            <i class="fa-regular fa-image"></i>
                          </div>
                          <div class="nn-detail-small"><?= h($label) ?> (not provided)</div>
                        <?php endif; ?>
                      </div>
                    <?php endforeach; ?>
                  </div>

                  <!-- Student details -->
                  <div class="nn-detail-section-title">Student details</div>
                  <div class="nn-detail-rule"></div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Approved service</div>
                    <div class="nn-detail-value"><?= h($row['approved_service']) ?></div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Religion</div>
                    <div class="nn-detail-value"><?= h($row['religion']) ?></div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Previous service &amp; organization</div>
                    <div class="nn-detail-value">
                      <?= h($row['previous_service']) ?>
                      <?php if (!empty($row['previous_org'])): ?>
                        &nbsp;·&nbsp;<?= h($row['previous_org']) ?>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Health status / surgery done</div>
                    <div class="nn-detail-value"><?= h($row['health_status']) ?></div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Any acute problem</div>
                    <div class="nn-detail-value"><?= h($row['acute_problem']) ?></div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Diagnosis / known health condition</div>
                    <div class="nn-detail-value"><?= nl2br(h($row['diagnosis_form'])) ?></div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Diagnosis form (Organization Name)</div>
                    <div class="nn-detail-value"><?= h($row['diagnosis_org']) ?></div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Sibling in BPCL (Nurture Nest)</div>
                    <div class="nn-detail-value">
                      <?= $hasSibling ? 'Yes' : 'No' ?>
                      <?php if ($hasSibling && !empty($row['sibling_name'])): ?>
                        &nbsp;– <?= h($row['sibling_name']) ?>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Family history of psychological illness (FHPI)</div>
                    <div class="nn-detail-value"><?= nl2br(h($row['fhpi'])) ?></div>
                  </div>

                  <!-- Parents -->
                  <div class="nn-detail-section-title">Parents</div>
                  <div class="nn-detail-rule"></div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Mother’s name</div>
                    <div class="nn-detail-value"><?= h($row['mother_name']) ?></div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Father’s name</div>
                    <div class="nn-detail-value"><?= h($row['father_name']) ?></div>
                  </div>

                  <div class="nn-detail-row mt-1">
                    <div class="nn-detail-label">Father – occupation / employment / phone</div>
                    <div class="nn-detail-value">
                      <?= h($row['father_occupation']) ?>
                      <?php if ($row['father_employment']): ?>
                        &nbsp;·&nbsp;<?= h($row['father_employment']) ?>
                      <?php endif; ?>
                      <?php if ($row['father_phone']): ?>
                        &nbsp;·&nbsp;<?= h($row['father_phone']) ?>
                      <?php endif; ?>
                    </div>
                  </div>

                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Mother – occupation / employment / phone</div>
                    <div class="nn-detail-value">
                      <?= h($row['mother_occupation']) ?>
                      <?php if ($row['mother_employment']): ?>
                        &nbsp;·&nbsp;<?= h($row['mother_employment']) ?>
                      <?php endif; ?>
                      <?php if ($row['mother_phone']): ?>
                        &nbsp;·&nbsp;<?= h($row['mother_phone']) ?>
                      <?php endif; ?>
                    </div>
                  </div>

                  <!-- Contact & admission -->
                  <div class="nn-detail-section-title">Contact & admission</div>
                  <div class="nn-detail-rule"></div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Residential address</div>
                    <div class="nn-detail-value"><?= nl2br(h($row['address'])) ?></div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Emergency contact</div>
                    <div class="nn-detail-value"><?= h($row['emergency_contact']) ?></div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Date of admission / duration</div>
                    <div class="nn-detail-value">
                      <?= h($row['admission_date']) ?>
                      <?php if ($row['duration']): ?>
                        &nbsp;·&nbsp;<?= h($row['duration']) ?>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Referred from</div>
                    <div class="nn-detail-value"><?= h($row['referred_from']) ?></div>
                  </div>
                  <div class="nn-detail-row">
                    <div class="nn-detail-label">Shift</div>
                    <div class="nn-detail-value"><?= h($row['shift']) ?></div>
                  </div>

                  <div class="nn-detail-row mt-2">
                    <div class="nn-detail-small">
                      Declaration:
                      <?= !empty($row['declaration']) ? 'Parent/guardian confirmed at time of form submission.' : 'Not ticked on form.' ?>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Edit Modal (FULL form + photos) -->
              <div class="modal fade nn-modal-zoom" id="editModal<?= $rid ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                  <div class="modal-content nn-edit-modal">
                    <form method="post" enctype="multipart/form-data">
                      <input type="hidden" name="action" value="edit">
                      <input type="hidden" name="id" value="<?= $rid ?>">
                      <input type="hidden" name="from" value="<?= h($from) ?>">
                      <input type="hidden" name="to" value="<?= h($to) ?>">

                      <div class="modal-header">
                        <div>
                          <div class="d-flex align-items-center gap-2 mb-1">
                            <span style="font-size:0.8rem; letter-spacing:0.14em; text-transform:uppercase;">Early
                              Intervention Application</span>
                          </div>
                          <h5 class="modal-title mb-0">
                            Edit – <?= h($row['student_name']) ?>
                          </h5>
                          <div class="mt-1">
                            <span class="nn-modal-pill">ID: <?= h($idNo) ?></span>
                            <?php if ($row['dob']): ?>
                              <span class="nn-modal-pill">DOB:
                                <?= h($row['dob']) ?>      <?= $age ? ' · ' . h($age) : '' ?>
                              </span>
                            <?php endif; ?>
                            <?php if ($row['shift']): ?>
                              <span class="nn-modal-pill"><?= h($row['shift']) ?> shift</span>
                            <?php endif; ?>
                            <span class="nn-modal-pill"><?= $hasSibling ? 'Sibling in BPCL' : 'No sibling in BPCL' ?></span>
                          </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                          aria-label="Close"></button>
                      </div>

                      <div class="modal-body">
                        <!-- Photos -->
                        <div class="nn-edit-section">
                          <div class="nn-edit-section-title">Photographs (re-upload if needed)</div>
                          <div class="row g-3">
                            <div class="col-md-4 text-center">
                              <div class="mb-2">
                                <?php if (!empty($row['photo_father'])): ?>
                                  <img src="<?= h($row['photo_father']) ?>" class="nn-photo-thumb mb-1" alt="Father photo">
                                <?php else: ?>
                                  <div class="nn-photo-thumb empty mb-1">
                                    <i class="fa-regular fa-image"></i>
                                  </div>
                                <?php endif; ?>
                              </div>
                              <label class="form-label mb-1">Photograph of Father</label>
                              <input type="file" name="photo_father" class="form-control form-control-sm" accept="image/*">
                            </div>

                            <div class="col-md-4 text-center">
                              <div class="mb-2">
                                <?php if (!empty($row['photo_mother'])): ?>
                                  <img src="<?= h($row['photo_mother']) ?>" class="nn-photo-thumb mb-1" alt="Mother photo">
                                <?php else: ?>
                                  <div class="nn-photo-thumb empty mb-1">
                                    <i class="fa-regular fa-image"></i>
                                  </div>
                                <?php endif; ?>
                              </div>
                              <label class="form-label mb-1">Photograph of Mother</label>
                              <input type="file" name="photo_mother" class="form-control form-control-sm" accept="image/*">
                            </div>

                            <div class="col-md-4 text-center">
                              <div class="mb-2">
                                <?php if (!empty($row['photo_student'])): ?>
                                  <img src="<?= h($row['photo_student']) ?>" class="nn-photo-thumb mb-1" alt="Student photo">
                                <?php else: ?>
                                  <div class="nn-photo-thumb empty mb-1">
                                    <i class="fa-regular fa-image"></i>
                                  </div>
                                <?php endif; ?>
                              </div>
                              <label class="form-label mb-1">Photograph of Student</label>
                              <input type="file" name="photo_student" class="form-control form-control-sm" accept="image/*">
                            </div>
                          </div>
                          <p class="nn-detail-small mt-2 mb-0">
                            Leave file fields empty to keep existing photos. Supported: JPG, JPEG, PNG, WEBP.
                          </p>
                        </div>

                        <!-- Student details -->
                        <div class="nn-edit-section">
                          <div class="nn-edit-section-title">Student details</div>
                          <div class="row g-3">
                            <div class="col-md-3">
                              <label class="form-label mb-1">Form ID (office use)</label>
                              <input type="text" name="id_no" class="form-control form-control-sm"
                                value="<?= h($row['id_no']) ?>">
                            </div>
                            <div class="col-md-5">
                              <label class="form-label mb-1">Student name <span class="text-danger">*</span></label>
                              <input type="text" name="student_name" class="form-control form-control-sm" required
                                value="<?= h($row['student_name']) ?>">
                            </div>
                            <div class="col-md-2">
                              <label class="form-label mb-1">Date of birth <span class="text-danger">*</span></label>
                              <input type="date" name="dob" class="form-control form-control-sm" required
                                value="<?= h($row['dob']) ?>">
                            </div>
                            <div class="col-md-2">
                              <label class="form-label mb-1">Blood group</label>
                              <input type="text" name="blood_group" class="form-control form-control-sm"
                                value="<?= h($row['blood_group']) ?>">
                            </div>

                            <div class="col-md-4">
                              <label class="form-label mb-1">Approved service</label>
                              <input type="text" name="approved_service" class="form-control form-control-sm"
                                value="<?= h($row['approved_service']) ?>">
                            </div>
                            <div class="col-md-4">
                              <label class="form-label mb-1">Religion</label>
                              <input type="text" name="religion" class="form-control form-control-sm"
                                value="<?= h($row['religion']) ?>">
                            </div>
                            <div class="col-md-4">
                              <label class="form-label mb-1">Shift</label>
                              <input type="text" name="shift" class="form-control form-control-sm"
                                placeholder="Morning / Noon / Evening" value="<?= h($row['shift']) ?>">
                            </div>

                            <div class="col-md-6">
                              <label class="form-label mb-1">Previous service</label>
                              <input type="text" name="previous_service" class="form-control form-control-sm"
                                value="<?= h($row['previous_service']) ?>">
                            </div>
                            <div class="col-md-6">
                              <label class="form-label mb-1">Previous organization</label>
                              <input type="text" name="previous_org" class="form-control form-control-sm"
                                value="<?= h($row['previous_org']) ?>">
                            </div>

                            <div class="col-md-6">
                              <label class="form-label mb-1">Health status / surgery done</label>
                              <input type="text" name="health_status" class="form-control form-control-sm"
                                value="<?= h($row['health_status']) ?>">
                            </div>
                            <div class="col-md-6">
                              <label class="form-label mb-1">Any acute problem</label>
                              <input type="text" name="acute_problem" class="form-control form-control-sm"
                                value="<?= h($row['acute_problem']) ?>">
                            </div>

                            <div class="col-12">
                              <label class="form-label mb-1">Diagnosis / known health condition</label>
                              <textarea name="diagnosis_form" rows="2"
                                class="form-control form-control-sm"><?= h($row['diagnosis_form']) ?></textarea>
                            </div>
                            <div class="col-12">
                              <label class="form-label mb-1">Diagnosis form (Organization Name)</label>
                              <input type="text" name="diagnosis_org" class="form-control form-control-sm"
                                value="<?= h($row['diagnosis_org']) ?>">
                            </div>
                          </div>
                        </div>

                        <!-- Sibling & FHPI -->
                        <div class="nn-edit-section">
                          <div class="nn-edit-section-title">Sibling & FHPI</div>
                          <div class="row g-3">
                            <div class="col-md-4">
                              <label class="form-label mb-1 d-block">Sibling in BPCL (Nurture Nest)</label>
                              <div class="d-flex gap-3">
                                <?php $sibVal = $row['sibling_bpcl'] ?? 'No'; ?>
                                <div class="form-check form-check-inline">
                                  <input class="form-check-input" type="radio" name="sibling_bpcl" id="sibYes<?= $rid ?>"
                                    value="Yes" <?= strtolower($sibVal) === 'yes' ? 'checked' : '' ?>>
                                  <label class="form-check-label" for="sibYes<?= $rid ?>">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                  <input class="form-check-input" type="radio" name="sibling_bpcl" id="sibNo<?= $rid ?>"
                                    value="No" <?= strtolower($sibVal) !== 'yes' ? 'checked' : '' ?>>
                                  <label class="form-check-label" for="sibNo<?= $rid ?>">No</label>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-8">
                              <label class="form-label mb-1">If yes, mention name</label>
                              <input type="text" name="sibling_name" class="form-control form-control-sm"
                                value="<?= h($row['sibling_name']) ?>">
                            </div>
                            <div class="col-12">
                              <label class="form-label mb-1">Family history of psychological illness (FHPI)</label>
                              <textarea name="fhpi" rows="2"
                                class="form-control form-control-sm"><?= h($row['fhpi']) ?></textarea>
                            </div>
                          </div>
                        </div>

                        <!-- Parents -->
                        <div class="nn-edit-section">
                          <div class="nn-edit-section-title">Parents</div>
                          <div class="row g-3">
                            <div class="col-md-6">
                              <label class="form-label mb-1">Mother’s name <span class="text-danger">*</span></label>
                              <input type="text" name="mother_name" class="form-control form-control-sm" required
                                value="<?= h($row['mother_name']) ?>">
                            </div>
                            <div class="col-md-6">
                              <label class="form-label mb-1">Father’s name <span class="text-danger">*</span></label>
                              <input type="text" name="father_name" class="form-control form-control-sm" required
                                value="<?= h($row['father_name']) ?>">
                            </div>

                            <div class="col-md-6">
                              <label class="form-label mb-1">Father – occupation</label>
                              <input type="text" name="father_occupation" class="form-control form-control-sm"
                                value="<?= h($row['father_occupation']) ?>">
                            </div>
                            <div class="col-md-6">
                              <label class="form-label mb-1">Father – employment details</label>
                              <input type="text" name="father_employment" class="form-control form-control-sm"
                                value="<?= h($row['father_employment']) ?>">
                            </div>

                            <div class="col-md-6">
                              <label class="form-label mb-1">Father – cell phone</label>
                              <input type="text" name="father_phone" class="form-control form-control-sm"
                                value="<?= h($row['father_phone']) ?>">
                            </div>
                            <div class="col-md-6">
                              <label class="form-label mb-1">Mother – cell phone</label>
                              <input type="text" name="mother_phone" class="form-control form-control-sm"
                                value="<?= h($row['mother_phone']) ?>">
                            </div>

                            <div class="col-md-6">
                              <label class="form-label mb-1">Mother – occupation</label>
                              <input type="text" name="mother_occupation" class="form-control form-control-sm"
                                value="<?= h($row['mother_occupation']) ?>">
                            </div>
                            <div class="col-md-6">
                              <label class="form-label mb-1">Mother – employment details</label>
                              <input type="text" name="mother_employment" class="form-control form-control-sm"
                                value="<?= h($row['mother_employment']) ?>">
                            </div>
                          </div>
                        </div>

                        <!-- Contact & admission -->
                        <div class="nn-edit-section mb-0">
                          <div class="nn-edit-section-title">Contact & admission</div>
                          <div class="row g-3">
                            <div class="col-12">
                              <label class="form-label mb-1">Residential address <span class="text-danger">*</span></label>
                              <textarea name="address" rows="2" class="form-control form-control-sm"
                                required><?= h($row['address']) ?></textarea>
                            </div>
                            <div class="col-md-4">
                              <label class="form-label mb-1">Emergency contact <span class="text-danger">*</span></label>
                              <input type="text" name="emergency_contact" class="form-control form-control-sm" required
                                value="<?= h($row['emergency_contact']) ?>">
                            </div>
                            <div class="col-md-3">
                              <label class="form-label mb-1">Date of admission</label>
                              <input type="date" name="admission_date" class="form-control form-control-sm"
                                value="<?= h($row['admission_date']) ?>">
                            </div>
                            <div class="col-md-2">
                              <label class="form-label mb-1">Duration</label>
                              <input type="text" name="duration" class="form-control form-control-sm"
                                placeholder="e.g. 6 months" value="<?= h($row['duration']) ?>">
                            </div>
                            <div class="col-md-3">
                              <label class="form-label mb-1">Referred from</label>
                              <input type="text" name="referred_from" class="form-control form-control-sm"
                                value="<?= h($row['referred_from']) ?>">
                            </div>
                            <div class="col-12">
                              <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="dec<?= $rid ?>"
                                  name="declaration" <?= !empty($row['declaration']) ? 'checked' : '' ?>>
                                <label class="form-check-label nn-detail-small" for="dec<?= $rid ?>">
                                  Declaration ticked at time of form submission.
                                </label>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                          Cancel
                        </button>
                        <button type="submit" class="btn btn-primary btn-sm">
                          <i class="fa-regular fa-floppy-disk me-1"></i>Save changes
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </main>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const searchInput = document.getElementById('searchInput');

    function applySearchFilter() {
      const q = (searchInput.value || '').toLowerCase().trim();
      const cards = document.querySelectorAll('#cardsContainer .nn-card');
      cards.forEach(card => {
        const text = card.getAttribute('data-search') || '';
        card.style.display = (!q || text.indexOf(q) !== -1) ? '' : 'none';
      });
    }

    // Simple client-side search filter
    searchInput.addEventListener('input', applySearchFilter);

    // auto-apply hint instantly on load
    window.addEventListener('DOMContentLoaded', () => {
      if (searchInput.value.trim() !== '') {
        applySearchFilter();
        searchInput.focus();
      }
    });
  </script>
</body>
</html>
