<?php
// ================== DB CONFIG (EDIT THIS) ==================
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'eip'; 

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) {
    die('Database connection failed: ' . $mysqli->connect_error);
}

// ================== HELPERS ==================
function eip_post($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

function eip_handle_upload($fieldName, $uploadRoot) {
    if (empty($_FILES[$fieldName]['name']) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$fieldName];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    // Allow only images
    $allowedExt = ['jpg','jpeg','png','webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return null;
    }

    if (!is_dir($uploadRoot)) {
        @mkdir($uploadRoot, 0775, true);
    }

    $safeName = $fieldName . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $targetFs  = rtrim($uploadRoot, '/\\') . DIRECTORY_SEPARATOR . $safeName;

    if (!move_uploaded_file($file['tmp_name'], $targetFs)) {
        return null;
    }

    // Return relative path for storing in DB
    return 'uploads/eip/' . $safeName;
}

$eip_success = false;
$eip_error   = '';

// ================== PROCESS FORM SUBMISSION ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic required fields
    $student_name      = eip_post('student_name');
    $gender            = eip_post('gender');
    $dob               = eip_post('dob');
    $mother_name       = eip_post('mother_name');
    $father_name       = eip_post('father_name');
    $address           = eip_post('address');
    $emergency_contact = eip_post('emergency_contact');

    if ($student_name === '' || $gender === '' || $dob === '' || $mother_name === '' || $father_name === '' || $address === '' || $emergency_contact === '') {
        $eip_error = 'Please fill in all required fields (marked with *).';
    } else {
        // Other fields
        $id_no             = eip_post('id_no');
        $blood_group       = eip_post('blood_group');
        $approved_service  = eip_post('approved_service');
        $religion          = eip_post('religion');
        $previous_service  = eip_post('previous_service');
        $previous_org      = eip_post('previous_org');
        $health_status     = eip_post('health_status');
        $acute_problem     = eip_post('acute_problem');
        $diagnosis_form    = eip_post('diagnosis_form');
        $diagnosis_org     = eip_post('diagnosis_org');
        $sibling_bpcl      = eip_post('sibling_bpcl') ?: 'No'; // default No
        $sibling_name      = eip_post('sibling_name');
        $fhpi              = eip_post('fhpi');

        $father_occupation = eip_post('father_occupation');
        $father_employment = eip_post('father_employment');
        $father_phone      = eip_post('father_phone');
        $mother_occupation = eip_post('mother_occupation');
        $mother_employment = eip_post('mother_employment');
        $mother_phone      = eip_post('mother_phone');

        $admission_date    = eip_post('admission_date');
        $duration          = eip_post('duration');
        $referred_from     = eip_post('referred_from');
        $shift             = eip_post('shift');

        $declaration       = isset($_POST['declaration']) ? 1 : 0;

        // File uploads
        $uploadRoot = __DIR__ . '/uploads/eip/';
        try {
            $photo_father  = eip_handle_upload('photo_father',  $uploadRoot);
            $photo_mother  = eip_handle_upload('photo_mother',  $uploadRoot);
            $photo_student = eip_handle_upload('photo_student', $uploadRoot);
        } catch (Exception $ex) {
            $photo_father = $photo_mother = $photo_student = null;
        }

        // Prepare INSERT (gender added)
        $sql = "INSERT INTO eip_applications (
                    id_no,
                    student_name,
                    gender,
                    dob,
                    blood_group,
                    approved_service,
                    religion,
                    previous_service,
                    previous_org,
                    health_status,
                    acute_problem,
                    diagnosis_form,
                    diagnosis_org,
                    sibling_bpcl,
                    sibling_name,
                    fhpi,
                    mother_name,
                    father_name,
                    father_occupation,
                    father_employment,
                    father_phone,
                    mother_occupation,
                    mother_employment,
                    mother_phone,
                    address,
                    emergency_contact,
                    admission_date,
                    duration,
                    referred_from,
                    shift,
                    declaration,
                    photo_father,
                    photo_mother,
                    photo_student
                ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $mysqli->prepare($sql);
        if (!$stmt) {
            $eip_error = 'Failed to prepare statement: ' . $mysqli->error;
        } else {
            $stmt->bind_param(
                str_repeat('s', 34),
                $id_no,
                $student_name,
                $gender,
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
                $photo_student
            );

            if ($stmt->execute()) {
                $eip_success = true;
                $_POST = []; // clear form
            } else {
                $eip_error = 'Failed to save application. Please try again.';
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Nurture Nest – EIP Enrolment Form</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" />
  <!-- Google Font (optional) -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<!-- Meta Pixel Code -->

<!-- End Meta Pixel Code -->
  <style>
    :root {
      /* ✅ BRAND COLORS (same as login.php) */
      --nn-primary: rgb(241,114,82);
      --nn-primary-alt: rgb(60,143,73);
      --nn-primary-soft: rgba(241, 114, 82, 0.12);

      --nn-deep: #1a2040;
      --nn-muted: #6b7084;
      --nn-border: rgba(255, 255, 255, 0.6);
    }

    * { box-sizing: border-box; }

    body {
      font-family: "Poppins", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background: radial-gradient(circle at top left, #ffe8f3 0, #f5f7ff 30%, #eef3ff 60%, #fefeff 100%);
      min-height: 100vh;
      color: #22253b;
    }

    .nn-wrapper { min-height: 100vh; display: flex; flex-direction: column; }
    .nn-header { padding: 1rem 0; }
    .nn-brand { display: flex; align-items: center; gap: 0.75rem; }
    .nn-brand img { height: 60px; width: auto; }
    .nn-brand-title { font-size: 0.95rem; line-height: 1.2; font-weight: 500; color: var(--nn-deep); }
    .nn-tagline { font-size: 0.75rem; color: var(--nn-muted); }
    .nn-back-link a {
      font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.35rem;
      color: var(--nn-muted); text-decoration: none;
    }
    .nn-back-link a:hover { color: var(--nn-primary); }

    .nn-main { flex: 1; padding-bottom: 3rem; }
    .nn-form-shell { max-width: 980px; margin: 0 auto; }

    .nn-form-card {
      background: rgba(255, 255, 255, 0.98);
      border-radius: 24px;
      padding: 2.25rem 1.75rem;
      box-shadow: 0 20px 60px rgba(16, 24, 48, 0.18);
      border: 1px solid var(--nn-border);
      backdrop-filter: blur(14px);
    }
    @media (min-width: 768px) {
      .nn-form-card { padding: 2.75rem 2.75rem; }
    }

    .nn-eyebrow { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.14em; font-weight: 600; color: var(--nn-muted); }
    .nn-title { font-weight: 700; font-size: 1.6rem; color: var(--nn-deep); }
    @media (min-width: 768px) { .nn-title { font-size: 2rem; } }
    .nn-highlight { color: var(--nn-primary); }
    .nn-info-text { font-size: 0.9rem; color: var(--nn-muted); }

    .nn-id-box { min-width: 210px; }
    .nn-id-box label { font-size: 0.8rem; color: var(--nn-muted); }

    .nn-pill {
      display: inline-flex; align-items: center; gap: 0.35rem;
      border-radius: 999px; padding: 0.35rem 0.8rem; font-size: 0.75rem;
      background: var(--nn-primary-soft); color: var(--nn-deep);
    }
    .nn-pill i { color: var(--nn-primary); }

    .nn-photo-row {
      display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.75rem;
    }
    @media (max-width: 575.98px) { .nn-photo-row { grid-template-columns: 1fr; } }

    .nn-photo-box {
      border: 1px dashed rgba(0, 0, 0, 0.12); border-radius: 16px;
      padding: 0.9rem 0.9rem 1rem; background: #f9fafc; text-align: center; position: relative;
    }
    .nn-photo-icon {
      width: 36px; height: 36px; border-radius: 999px; display: inline-flex; align-items: center;
      justify-content: center; background: white; color: var(--nn-primary);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06); margin-bottom: 0.35rem;
    }
    .nn-photo-box label { font-size: 0.8rem; font-weight: 500; display: block; }
    .nn-photo-box span { font-size: 0.7rem; color: var(--nn-muted); }
    .nn-photo-box input[type="file"] { opacity: 0; position: absolute; inset: 0; cursor: pointer; }

    .nn-section-title {
      font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.14em;
      font-weight: 600; color: var(--nn-muted); margin-bottom: 0.4rem;
    }
    .nn-section-rule {
      height: 1px; width: 100%;
      background: linear-gradient(to right, rgba(0, 0, 0, 0.12), transparent);
      margin-bottom: 0.9rem;
    }

    .form-label { font-size: 0.82rem; font-weight: 500; color: #4a4e63; }
    .form-label .req { color: #d12053; margin-left: 2px; }

    .form-control, .form-select {
      border-radius: 10px; border-color: rgba(19, 31, 55, 0.12); font-size: 0.86rem;
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--nn-primary);
      box-shadow: 0 0 0 0.16rem rgba(241, 114, 82, 0.15); /* ✅ updated shadow color */
    }

    .nn-table {
      font-size: 0.8rem; border-radius: 12px; overflow: hidden;
      border: 1px solid rgba(15, 23, 42, 0.08);
    }
    .nn-table thead { background: #f5f6fb; }
    .nn-table th, .nn-table td { padding: 0.4rem 0.55rem; vertical-align: middle; }
    .nn-table th:first-child { width: 16%; white-space: nowrap; }

    .nn-small-note { font-size: 0.75rem; color: var(--nn-muted); }

    .nn-footer-note {
      font-size: 0.75rem; text-align: center; margin-top: 1.75rem; padding-top: 0.75rem;
      border-top: 1px dashed rgba(15, 23, 42, 0.18);
      color: var(--nn-muted); text-transform: uppercase; letter-spacing: 0.08em;
    }

    .nn-submit-row {
      margin-top: 1.2rem; padding-top: 0.8rem;
      border-top: 1px solid rgba(15, 23, 42, 0.08);
    }

    .btn-cta {
      border-radius: 999px;
      background: linear-gradient(135deg, var(--nn-primary), var(--nn-primary-alt)); /* ✅ updated gradient */
      border: none; color: #fff; font-weight: 600; font-size: 0.9rem;
      padding-inline: 1.6rem; box-shadow: 0 12px 28px rgba(241, 114, 82, 0.4); /* ✅ updated shadow */
    }
    .btn-cta:hover {
      color: #fff; filter: brightness(1.02);
      box-shadow: 0 16px 36px rgba(241, 114, 82, 0.45); /* ✅ updated shadow */
    }

    .nn-legal {
      font-size: 0.72rem; color: #7b7f92; text-align: center; padding: 1rem 0 0.5rem;
    }

    .nn-photo-file {
      display: block; margin-top: 0.25rem; font-size: 0.7rem; color: var(--nn-muted);
      white-space: nowrap; text-overflow: ellipsis; overflow: hidden; max-width: 100%;
    }
    .nn-photo-box.has-file { border-style: solid; border-color: var(--nn-primary); background: #ffffff; }
    .nn-photo-box.has-file .nn-photo-icon { background: var(--nn-primary); color: #fff; }
    .nn-photo-box.has-file .nn-photo-file { color: var(--nn-primary); font-weight: 500; }

    /* ===================== PRINT PERFECT LAYOUT ===================== */
    .print-only { display: none !important; }

    @media print {
      @page { margin: 12mm; }

      body {
        background: #fff !important;
        color: #000 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        font-size: 12pt;
      }

      /* hide web UI bits */
      .nn-header,
      .nn-pill,
      .nn-eyebrow,
      .nn-info-text,
      .nn-photo-row,
      .nn-submit-row,
      .nn-footer-note,
      .nn-legal,
      .alert,
      .nn-back-link,
      .print-btn {
        display: none !important;
      }

      .nn-form-shell,
      .nn-form-card {
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
      }

      /* show print header/footer */
      .print-only { display: block !important; }

      /* ---- Header ---- */
      .print-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10mm;
        margin-bottom: 6mm;
        border-bottom: 2px solid #000;
        padding-bottom: 4mm;
      }
      .print-logo {
        display: flex; align-items: center; gap: 6mm;
      }
      .print-logo img { height: 22mm; width: auto; }
      .print-logo .title {
        font-weight: 800; font-size: 14pt; line-height: 1.15;
      }
      .print-logo .sub {
        font-size: 9pt; font-weight: 700; margin-top: 1mm; letter-spacing: 0.04em;
      }

      .print-photos {
        display: grid;
        grid-template-columns: repeat(3, 22mm);
        gap: 3mm;
      }
      .print-photo-box {
        width: 22mm; height: 26mm;
        border: 1px solid #000;
        font-size: 7.5pt;
        display: flex; align-items: center; justify-content: center; text-align: center;
        padding: 1mm;
      }

      /* make fields dotted like paper form */
      .form-control,
      .form-select,
      textarea {
        border: none !important;
        border-bottom: 1px dotted #000 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        padding: 0 0 1mm 0 !important;
        height: auto !important;
        background: transparent !important;
        font-size: 11pt !important;
      }

      textarea { min-height: 10mm !important; }

      .form-label {
        color: #000 !important;
        font-size: 9.5pt !important;
        font-weight: 700 !important;
        text-transform: none !important;
        margin-bottom: 1mm !important;
      }

      .nn-section-title {
        color: #000 !important;
        font-size: 10pt !important;
        font-weight: 800 !important;
        letter-spacing: 0.08em !important;
        margin-top: 4mm !important;
      }
      .nn-section-rule {
        background: #000 !important;
        height: 1px !important;
        margin-bottom: 2.5mm !important;
      }

      /* profession table like form */
      .nn-table {
        border: 1px solid #000 !important;
        font-size: 10pt !important;
      }
      .nn-table th,
      .nn-table td {
        border: 1px solid #000 !important;
        padding: 2mm !important;
      }
      .nn-table thead { background: #fff !important; }

      /* compact spacing */
      .row.g-3 { --bs-gutter-y: 2.5mm; --bs-gutter-x: 4mm; }

      /* remove required asterisk red */
      .req { color: #000 !important; }

      /* keep checkbox visible */
      .form-check-input { transform: scale(1.1); margin-top: 1mm; }

      /* ---- Print Footer + Signatures ---- */
      .print-footer {
        margin-top: 10mm;
        page-break-inside: avoid;
      }
      .print-sign-row {
        display: flex;
        justify-content: space-between;
        gap: 18mm;
        margin-top: 8mm;
      }
      .print-sign-col {
        flex: 1;
        text-align: center;
      }
      .print-sign-line {
        border-top: 1.5px solid #000;
        margin-top: 18mm;
        padding-top: 2mm;
        font-size: 9.5pt;
        font-weight: 700;
      }

      .print-contact {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 6mm;
        font-size: 9pt;
        font-weight: 600;
      }
      .print-contact .site { font-weight: 700; }
      .print-contact .addr { font-weight: 600; }

      .print-disclaimer {
        margin-top: 5mm;
        border-top: 2px solid #000;
        padding-top: 2mm;
        text-align: center;
        font-size: 9pt;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
      }
    }

    /* ===== FAST PRINT PREVIEW (apply print layout BEFORE window.print) ===== */
    body.printing {
      background: #fff !important;
      color: #000 !important;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    body.printing .nn-header,
    body.printing .nn-pill,
    body.printing .nn-eyebrow,
    body.printing .nn-info-text,
    body.printing .nn-photo-row,
    body.printing .nn-submit-row,
    body.printing .nn-footer-note,
    body.printing .nn-legal,
    body.printing .alert,
    body.printing .nn-back-link,
    body.printing .print-btn {
      display: none !important;
    }

    body.printing .nn-form-shell,
    body.printing .nn-form-card {
      max-width: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
      border: none !important;
      box-shadow: none !important;
      background: transparent !important;
    }

    body.printing .print-only {
      display: block !important;
    }

    body.printing .form-control,
    body.printing .form-select,
    body.printing textarea {
      border: none !important;
      border-bottom: 1px dotted #000 !important;
      border-radius: 0 !important;
      box-shadow: none !important;
      padding: 0 0 1mm 0 !important;
      height: auto !important;
      background: transparent !important;
    }
  </style>
</head>

<body>
<div class="nn-wrapper">

  <!-- PRINT HEADER (only visible in print) -->
  <div class="print-only print-header">
    <div class="print-logo">
      <img src="images/ATI_NN.png" alt="Nurture Nest Logo">
      <div>
        <div class="title">NURTURE NEST</div>
        <div class="sub">A CHILD DEVELOPMENT CENTRE BY BPCL</div>
        <div style="font-size:8pt; font-weight:700; margin-top:1mm;">NURTURING CHILDREN TO FLOURISH</div>
      </div>
    </div>

    <div class="print-photos">
      <div class="print-photo-box">Photograph<br>of Father</div>
      <div class="print-photo-box">Photograph<br>of Mother</div>
      <div class="print-photo-box">Photograph<br>of Student</div>
    </div>
  </div>

  <!-- Header -->
  <header class="nn-header">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center gap-3">
        <div class="nn-brand">
          <img src="images/ATI_NN.png" alt="Nurture Nest Logo">
          <div>
            <div class="nn-brand-title">Nurture Nest – A Child Development Centre by BPCL</div>
            <div class="nn-tagline">Nurturing children to flourish</div>
          </div>
        </div>
        <div class="nn-back-link text-end">
          <a href="index.php">
            <i class="fa-solid fa-arrow-left-long"></i>
            Back to Nurture Nest
          </a>
        </div>
      </div>
    </div>
  </header>

  <!-- Main -->
  <main class="nn-main">
    <div class="container nn-form-shell">

      <?php if ($eip_success): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
          <strong>Thank you.</strong> Your EIP enrolment form has been submitted.
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php elseif ($eip_error): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
          <i class="fa-solid fa-triangle-exclamation me-1"></i><?= htmlspecialchars($eip_error) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <div class="nn-form-card">
        <!-- Top title row -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
          <div>
            <div class="nn-eyebrow mb-1">Early Intervention Programme</div>
            <h1 class="nn-title mb-1">
              EIP <span class="nn-highlight">Enrolment Form</span>
            </h1>
            <p class="nn-info-text mb-2">
              Please share accurate details about your child and family. Our coordinator will contact you
              to confirm assessment schedules and program placement.
            </p>
            <div class="d-flex flex-wrap gap-2">
              <span class="nn-pill"><i class="fa-solid fa-child-reaching"></i> Ages 2.5 – 6 years</span>
              <span class="nn-pill"><i class="fa-solid fa-people-roof"></i> Family-centred care</span>
            </div>
          </div>
          <div class="nn-id-box">
            <label for="id_no" class="form-label mb-1">ID No. <span class="nn-small-note">(office use)</span></label>
            <input type="text" id="id_no" name="id_no" class="form-control form-control-sm"
                   value="<?= htmlspecialchars($_POST['id_no'] ?? '') ?>"
                   placeholder="Will be generated by centre">
          </div>
        </div>

        <!-- Photograph upload row (screen only) -->
        <div class="mb-4">
          <div class="nn-section-title">Photographs (optional)</div>
          <div class="nn-section-rule"></div>
          <div class="nn-photo-row">
            <div class="nn-photo-box">
              <div class="nn-photo-icon"><i class="fa-solid fa-user-tie"></i></div>
              <label>Photograph of Father</label>
              <span class="nn-photo-file" data-default="Click/tap to choose file">Click/tap to choose file</span>
              <input type="file" name="photo_father" form="eipForm" accept="image/*"
                     onchange="nnUpdatePhotoLabel(this)">
            </div>
            <div class="nn-photo-box">
              <div class="nn-photo-icon"><i class="fa-solid fa-person-dress"></i></div>
              <label>Photograph of Mother</label>
              <span class="nn-photo-file" data-default="Click/tap to choose file">Click/tap to choose file</span>
              <input type="file" name="photo_mother" form="eipForm" accept="image/*"
                     onchange="nnUpdatePhotoLabel(this)">
            </div>
            <div class="nn-photo-box">
              <div class="nn-photo-icon"><i class="fa-solid fa-child"></i></div>
              <label>Photograph of Student</label>
              <span class="nn-photo-file" data-default="Click/tap to choose file">Click/tap to choose file</span>
              <input type="file" name="photo_student" form="eipForm" accept="image/*"
                     onchange="nnUpdatePhotoLabel(this)">
            </div>
          </div>
        </div>

        <!-- Print button (screen only) -->
        <div class="text-end mb-3">
          <button type="button" class="btn btn-sm btn-outline-secondary print-btn" onclick="nnFastPrint()">
            <i class="fa-solid fa-print me-1"></i> Print Form
          </button>
        </div>

        <!-- Actual form -->
        <form id="eipForm" action="" method="post" enctype="multipart/form-data">

          <!-- Student details -->
          <div class="mb-4">
            <div class="nn-section-title">Student details</div>
            <div class="nn-section-rule"></div>

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full name <span class="req">*</span></label>
                <input type="text" name="student_name" class="form-control" required
                       value="<?= htmlspecialchars($_POST['student_name'] ?? '') ?>">
              </div>

              <div class="col-md-2">
                <label class="form-label">Gender <span class="req">*</span></label>
                <?php $g = $_POST['gender'] ?? ''; ?>
                <select name="gender" class="form-select" required>
                  <option value="">Select</option>
                  <option value="Male" <?= $g === 'Male' ? 'selected' : '' ?>>Male</option>
                  <option value="Female" <?= $g === 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
              </div>

              <div class="col-md-4">
                <label class="form-label">Date of birth <span class="req">*</span></label>
                <input type="date" name="dob" class="form-control" required
                       value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>">
              </div>

              <div class="col-md-2">
                <label class="form-label">Blood group</label>
                <input type="text" name="blood_group" class="form-control" placeholder="e.g. A+"
                       value="<?= htmlspecialchars($_POST['blood_group'] ?? '') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label">Approved service</label>
                <input type="text" name="approved_service" class="form-control"
                       value="<?= htmlspecialchars($_POST['approved_service'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Religion</label>
                <input type="text" name="religion" class="form-control"
                       value="<?= htmlspecialchars($_POST['religion'] ?? '') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label">Previous service</label>
                <input type="text" name="previous_service" class="form-control"
                       value="<?= htmlspecialchars($_POST['previous_service'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Previous Organization</label>
                <input type="text" name="previous_org" class="form-control"
                       value="<?= htmlspecialchars($_POST['previous_org'] ?? '') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label">Health status / surgery done</label>
                <input type="text" name="health_status" class="form-control"
                       value="<?= htmlspecialchars($_POST['health_status'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Any acute problem</label>
                <input type="text" name="acute_problem" class="form-control"
                       value="<?= htmlspecialchars($_POST['acute_problem'] ?? '') ?>">
              </div>

              <div class="col-12">
                <label class="form-label">Diagnosis / known health condition</label>
                <textarea class="form-control" name="diagnosis_form" rows="2"><?= htmlspecialchars($_POST['diagnosis_form'] ?? '') ?></textarea>
              </div>

              <div class="col-12">
                <label class="form-label">Diagnosis form (Organization Name)</label>
                <input type="text" name="diagnosis_org" class="form-control"
                       value="<?= htmlspecialchars($_POST['diagnosis_org'] ?? '') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label d-block">Sibling in BPCL (Nurture Nest)</label>
                <?php $sib = $_POST['sibling_bpcl'] ?? 'No'; ?>
                <div class="d-flex gap-3">
                  <div class="form-check">
                    <input class="form-check-input" type="radio" id="sibling_yes" name="sibling_bpcl" value="Yes" <?= $sib === 'Yes' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="sibling_yes">Yes</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" id="sibling_no" name="sibling_bpcl" value="No" <?= $sib === 'No' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="sibling_no">No</label>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label">If yes, mention name</label>
                <input type="text" name="sibling_name" class="form-control"
                       value="<?= htmlspecialchars($_POST['sibling_name'] ?? '') ?>">
              </div>

              <div class="col-12">
                <label class="form-label">Family history of psychological illness (FHPI)</label>
                <textarea class="form-control" name="fhpi" rows="2"><?= htmlspecialchars($_POST['fhpi'] ?? '') ?></textarea>
              </div>
            </div>
          </div>

          <!-- Parents details -->
          <div class="mb-4">
            <div class="nn-section-title">Parents details</div>
            <div class="nn-section-rule"></div>

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Mother’s name <span class="req">*</span></label>
                <input type="text" name="mother_name" class="form-control" required
                       value="<?= htmlspecialchars($_POST['mother_name'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Father’s name <span class="req">*</span></label>
                <input type="text" name="father_name" class="form-control" required
                       value="<?= htmlspecialchars($_POST['father_name'] ?? '') ?>">
              </div>
            </div>
          </div>

          <!-- Profession -->
          <div class="mb-4">
            <div class="nn-section-title">Profession</div>
            <div class="nn-section-rule"></div>

            <div class="table-responsive">
              <table class="table nn-table mb-0">
                <thead>
                  <tr>
                    <th></th>
                    <th>Occupation</th>
                    <th>Employment details</th>
                    <th>Cell phone</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th scope="row">Father</th>
                    <td><input type="text" name="father_occupation" class="form-control form-control-sm"
                               value="<?= htmlspecialchars($_POST['father_occupation'] ?? '') ?>"></td>
                    <td><input type="text" name="father_employment" class="form-control form-control-sm"
                               value="<?= htmlspecialchars($_POST['father_employment'] ?? '') ?>"></td>
                    <td><input type="text" name="father_phone" class="form-control form-control-sm"
                               value="<?= htmlspecialchars($_POST['father_phone'] ?? '') ?>"></td>
                  </tr>
                  <tr>
                    <th scope="row">Mother</th>
                    <td><input type="text" name="mother_occupation" class="form-control form-control-sm"
                               value="<?= htmlspecialchars($_POST['mother_occupation'] ?? '') ?>"></td>
                    <td><input type="text" name="mother_employment" class="form-control form-control-sm"
                               value="<?= htmlspecialchars($_POST['mother_employment'] ?? '') ?>"></td>
                    <td><input type="text" name="mother_phone" class="form-control form-control-sm"
                               value="<?= htmlspecialchars($_POST['mother_phone'] ?? '') ?>"></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Contact details -->
          <div class="mb-4">
            <div class="nn-section-title">Contact details</div>
            <div class="nn-section-rule"></div>

            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">Residential address <span class="req">*</span></label>
                <textarea name="address" class="form-control" rows="2" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">Emergency contact <span class="req">*</span></label>
                <input type="text" name="emergency_contact" class="form-control" required
                       value="<?= htmlspecialchars($_POST['emergency_contact'] ?? '') ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label">Date of admission</label>
                <input type="date" name="admission_date" class="form-control"
                       value="<?= htmlspecialchars($_POST['admission_date'] ?? '') ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label">Duration</label>
                <input type="text" name="duration" class="form-control" placeholder="e.g. 6 months"
                       value="<?= htmlspecialchars($_POST['duration'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Referred from</label>
                <input type="text" name="referred_from" class="form-control"
                       value="<?= htmlspecialchars($_POST['referred_from'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Shift</label>
                <input type="text" name="shift" class="form-control" placeholder="Morning / Noon / Evening"
                       value="<?= htmlspecialchars($_POST['shift'] ?? '') ?>">
              </div>
            </div>
          </div>

          <!-- Declaration + submit -->
          <div class="nn-submit-row d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="declaration" name="declaration" required
                       <?= isset($_POST['declaration']) ? 'checked' : '' ?>>
                <label class="form-check-label nn-small-note" for="declaration">
                  I hereby declare that the information provided is true to the best of my knowledge.
                </label>
              </div>
              <div class="nn-small-note mt-2">
                Parent’s signature and authorized signature will be taken at the centre during admission.
              </div>
            </div>
            <div class="text-md-end">
              <button type="submit" class="btn btn-cta">
                Submit EIP Enrolment
              </button>
            </div>
          </div>

          <div class="nn-footer-note">
            THIS DOCUMENTATION IS NOT FOR LEGAL PURPOSE
          </div>
        </form>

        <!-- PRINT FOOTER (only visible in print) -->
        <div class="print-only print-footer">
          <div class="print-sign-row">
            <div class="print-sign-col">
              <div class="print-sign-line">Parent’s Signature</div>
            </div>
            <div class="print-sign-col">
              <div class="print-sign-line">Authorized Signature</div>
            </div>
          </div>

          <div class="print-contact">
            <div class="site">www.nurturenestbd.com</div>
            <div class="addr">Shimanto Shambhar Shopping Complex, 6th Floor, Dhanmondi, Road No. 2, Dhaka-1205</div>
            <div class="care">Care Line: 09 604 604 604</div>
          </div>

          <div class="print-disclaimer">
            THIS DOCUMENTATION IS NOT FOR LEGAL PURPOSE
          </div>
        </div>

      </div>

      <div class="nn-legal">
        Shimanto Shambhar Shopping Complex, 6th Floor, Dhanmondi, Road No. 2, Dhaka-1205 &nbsp;·&nbsp;
        Care Line: 09 604 604 604
      </div>
    </div>
  </main>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function nnUpdatePhotoLabel(input) {
    const box = input.closest('.nn-photo-box');
    if (!box) return;

    const labelSpan = box.querySelector('.nn-photo-file');
    if (!labelSpan) return;

    if (input.files && input.files[0]) {
      const fileName = input.files[0].name;
      labelSpan.textContent = 'Selected: ' + fileName;
      box.classList.add('has-file');
    } else {
      labelSpan.textContent = labelSpan.dataset.default || 'Click/tap to choose file';
      box.classList.remove('has-file');
    }
  }
</script>
<script>
  function nnUpdatePhotoLabel(input) {
    const box = input.closest('.nn-photo-box');
    if (!box) return;

    const labelSpan = box.querySelector('.nn-photo-file');
    if (!labelSpan) return;

    if (input.files && input.files[0]) {
      const fileName = input.files[0].name;
      labelSpan.textContent = 'Selected: ' + fileName;
      box.classList.add('has-file');
    } else {
      labelSpan.textContent = labelSpan.dataset.default || 'Click/tap to choose file';
      box.classList.remove('has-file');
    }
  }

  // ===== Fast print: switch to print-like layout first, then open preview =====
  function nnFastPrint() {
    document.body.classList.add('printing');

    // let browser apply the class/layout first
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        window.print();
      });
    });
  }

  // cleanup after print
  window.addEventListener('afterprint', () => {
    document.body.classList.remove('printing');
  });
</script>

</body>
</html>
