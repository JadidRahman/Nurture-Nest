<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "eip"; // DB NAME

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

/* ========== HELPERS ========== */
function pstr($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
function postv($key, $default='') {
    return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

/* ========== STATE ========== */
$msg = "";
$err = "";

/* ========== HANDLE ACTIONS ========== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Fields
    $tag        = postv('tag');
    $date_label = postv('date_label'); // stored as DATE string (YYYY-MM-DD) or similar
    $title      = postv('title');
    $body       = $_POST['body'] ?? ''; // raw, allow HTML + line breaks

    // Dropdown: Meta Icon
    $meta_icon  = postv('meta_icon', 'fa-solid fa-clock');

    // Dropdown: Meta text (Morning / Day / Evening)
    $meta_text  = postv('meta_text'); // e.g. "Morning", "Day", "Evening"

    // Button URL + Label (can be URL or phone or slug)
    $button_url   = postv('button_url');   // maps to DB: button_url
    $button_label = postv('button_label'); // maps to DB: button_label

    // Sort order from dropdown (0–20 etc.)
    $sort_order = (int)($_POST['sort_order'] ?? 0);

    // Status (instead of is_active) – 1=visible, 0=hidden
    $status  = isset($_POST['status']) ? 1 : 0;

   // Handle image upload
// Handle image upload
$upload_dir      = __DIR__ . "/../assets/img/notice/";  
$new_image_path  = null;
$upload_err_msg  = "";

// Only try if a file was actually chosen
if (!empty($_FILES['image']['name'])) {

    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $upload_err_msg = "Image upload error (code {$_FILES['image']['error']}).";
    } else {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if (!in_array($ext, $allowed, true)) {
            $upload_err_msg = "Invalid image format.";
        } else {

            if (!is_dir($upload_dir)) {
                @mkdir($upload_dir, 0775, true);
            }

            $fname  = 'notice_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
            $target = $upload_dir . $fname;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                // Store web path in DB
                $new_image_path = "assets/img/notice/" . $fname;
            } else {
                $upload_err_msg = "Failed to save image to: $upload_dir";
            }
        }
    }
}

if ($upload_err_msg !== "" && !$err) {
    $err = $upload_err_msg;
}



    if (!$err && $action === 'add') {
        $sql = "INSERT INTO nn_notices
            (tag, date_label, title, body, meta_icon, meta_text,
             button_url, button_label, image_path, sort_order, status)
            VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param(
                "sssssssssii",
                $tag,
                $date_label,
                $title,
                $body,
                $meta_icon,
                $meta_text,
                $button_url,
                $button_label,
                $new_image_path,
                $sort_order,
                $status
            );
            if ($stmt->execute()) {
                $msg = "Notice added successfully.";
            } else {
                $err = "Insert failed: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $err = "Prepare failed: " . $conn->error;
        }
    }

    if (!$err && $action === 'edit') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        // Get current image if not replaced
        $res = $conn->query("SELECT image_path FROM nn_notices WHERE id={$id} LIMIT 1");
        $old = $res ? $res->fetch_assoc() : null;
        $current_img = $old['image_path'] ?? null;
        if ($new_image_path === null) {
            $new_image_path = $current_img;
        }

        $sql = "UPDATE nn_notices
                SET tag=?, date_label=?, title=?, body=?, meta_icon=?, meta_text=?,
                    button_url=?, button_label=?, image_path=?, sort_order=?, status=?
                WHERE id=?";

            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param(
                    "sssssssssiii",
                    $tag,
                    $date_label,
                    $title,
                    $body,
                    $meta_icon,
                    $meta_text,
                    $button_url,
                    $button_label,
                    $new_image_path,
                    $sort_order,
                    $status,
                    $id
                );
                if ($stmt->execute()) {
                    $msg = "Notice updated successfully.";
                } else {
                    $err = "Update failed: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $err = "Prepare failed: " . $conn->error;
            }
        }
    }
}

// Hard delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id > 0) {
        $conn->query("DELETE FROM nn_notices WHERE id={$id} LIMIT 1");
        $msg = "Notice deleted.";
    }
}

// Toggle status (1 ↔ 0)
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    if ($id > 0) {
        $conn->query("UPDATE nn_notices SET status = 1 - status WHERE id={$id} LIMIT 1");
        $msg = "Notice visibility updated.";
    }
}

/* ========== FETCH EDIT NOTICE ========== */
$edit_notice = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    if ($eid > 0) {
        $res = $conn->query("SELECT * FROM nn_notices WHERE id={$eid} LIMIT 1");
        $edit_notice = $res ? $res->fetch_assoc() : null;
    }
}

/* ========== FILTERS (simple, client-side enhanced) ========== */
$tagFilter  = $_GET['tag']  ?? '';
$searchTerm = $_GET['q']    ?? '';

$filterSql = "SELECT * FROM nn_notices WHERE 1=1";
if ($tagFilter !== '') {
    $safeTag = $conn->real_escape_string($tagFilter);
    $filterSql .= " AND tag = '{$safeTag}'";
}
if ($searchTerm !== '') {
    $safeQ = $conn->real_escape_string($searchTerm);
    $filterSql .= " AND (title LIKE '%{$safeQ}%' OR body LIKE '%{$safeQ}%')";
}
$filterSql .= " ORDER BY sort_order ASC, updated_at DESC";
$list_res = $conn->query($filterSql);

// Distinct tags for filter pills
$tags_res = $conn->query("SELECT DISTINCT tag FROM nn_notices ORDER BY tag ASC");
$tags = [];
if ($tags_res) {
    while ($row = $tags_res->fetch_assoc()) {
        if (!empty($row['tag'])) {
            $tags[] = $row['tag'];
        }
    }
}

// default status for toggle hint
$defaultStatus = (isset($edit_notice['status']) ? (int)$edit_notice['status'] : 1) === 1;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Nurture Nest · Notice Manager</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap + Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-..."
        crossorigin="anonymous" referrerpolicy="no-referrer"/>

  <style>
    :root {
      /* Brand colors */
      --nn-primary: rgb(241,114,82);
      --nn-primary-alt: rgb(60,143,73);

      /* Derived tokens */
      --nn-accent: var(--nn-primary);
      --nn-accent-2: var(--nn-primary-alt);
      --nn-bg-soft: #fef4f0;
      --nn-deep: #101322;
      --nn-muted: #6b7280;
    }

    body {
      min-height:100vh;
      background:
        radial-gradient(circle at top left, rgba(241,114,82,.14), transparent 55%),
        radial-gradient(circle at 120% 0, rgba(60,143,73,.16), transparent 55%),
        #f8fafc;
      color:#111827;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }
    .nn-shell {
      max-width: 1320px;
    }
    .nn-header {
      border-radius: 1.4rem;
      padding: 1.2rem 1.4rem;
      background: linear-gradient(135deg,
                  rgba(241,114,82,0.16),
                  rgba(60,143,73,0.10));
      border:1px solid rgba(241,114,82,.35);
      box-shadow: 0 16px 40px rgba(15,23,42,.12);
      backdrop-filter: blur(10px);
    }
    .nn-header-title {
      font-weight: 700;
      letter-spacing: .02em;
      color: var(--nn-deep);
    }
    .badge-soft-nn {
      border-radius:999px;
      font-size:.72rem;
      padding:.2rem .7rem;
      font-weight:600;
      background:rgba(241,114,82,.14);
      color:rgb(154,63,36);
      border:1px solid rgba(241,114,82,.40);
    }
    .nn-chip {
      border-radius:999px;
      padding:.35rem .85rem;
      border:1px solid rgba(148,163,184,.6);
      font-size:.78rem;
      display:inline-flex;
      align-items:center;
      gap:.4rem;
      color:#4b5563;
      background:rgba(255,255,255,.9);
      backdrop-filter: blur(8px);
    }
    .nn-chip i {
      font-size:.75rem;
      color: var(--nn-primary);
    }
    .nn-chip-ghost {
      border-style:dashed;
      background:transparent;
    }

    .btn-nn-primary {
      background:linear-gradient(135deg, var(--nn-primary), var(--nn-primary-alt));
      border:none;
      color:#fff !important;
      font-weight:600;
      box-shadow:0 12px 30px rgba(241,114,82,.4);
    }
    .btn-nn-primary:hover {
      opacity:.96;
      color:#fff !important;
      box-shadow:0 16px 40px rgba(241,114,82,.5);
    }
    .btn-nn-ghost {
      border-radius:999px;
      border:1px solid rgba(148,163,184,.7);
      background:rgba(255,255,255,.95);
      color:#111827;
      font-weight:500;
    }
    .btn-nn-ghost:hover {
      background:rgba(241,114,82,.06);
      color:#111827;
      border-color:rgba(241,114,82,.7);
    }

    .card-soft {
      border-radius: 1.3rem;
      border:1px solid rgba(148,163,184,.35);
      background:rgba(255,255,255,.96);
      box-shadow:0 14px 38px rgba(15,23,42,.12);
    }
    .card-soft-header {
      border-bottom:1px solid rgba(226,232,240,.9);
      padding:.85rem 1.1rem;
    }
    .form-control, .form-select {
      border-radius:.8rem;
      border:1px solid rgba(148,163,184,.7);
      font-size:.85rem;
    }
    .form-control:focus, .form-select:focus {
      border-color:var(--nn-primary);
      box-shadow:0 0 0 1px rgba(241,114,82,.35);
    }

    .nn-pill-filter {
      border-radius:999px;
      border:1px solid transparent;
      background:rgba(255,255,255,.9);
      font-size:.78rem;
      padding:.3rem .75rem;
      display:inline-flex;
      align-items:center;
      gap:.3rem;
      cursor:pointer;
      color:#4b5563;
    }
    .nn-pill-filter.active {
      background:linear-gradient(135deg,
                    rgba(241,114,82,.18),
                    rgba(60,143,73,.12));
      border-color:rgba(241,114,82,.7);
      color:#111827;
      font-weight:600;
    }
    .nn-pill-filter i {
      font-size:.72rem;
      color:var(--nn-primary);
    }

    /* Live preview notice card (mimics frontend style) */
    .nn-preview-card {
      border-radius:1.4rem;
      border:1px solid rgba(148,163,184,.35);
      background:linear-gradient(135deg,
                  rgba(255,255,255,.98),
                  rgba(255,247,243,1));
      padding:1rem;
      display:flex;
      gap:1rem;
      align-items:stretch;
      position:relative;
      overflow:hidden;
    }
    .nn-preview-card::before {
      content:"";
      position:absolute;
      inset:0;
      background:radial-gradient(circle at top right, rgba(241,114,82,.10), transparent 55%),
                 radial-gradient(circle at bottom left, rgba(60,143,73,.09), transparent 55%);
      opacity:1;
      pointer-events:none;
    }
    .nn-preview-main {
      position:relative;
      z-index:2;
      flex:1 1 60%;
      min-width:0;
    }
    .nn-preview-media {
      position:relative;
      z-index:2;
      flex:0 0 38%;
      border-radius:1rem;
      overflow:hidden;
      background:#020617;
      display:flex;
      align-items:center;
      justify-content:center;
      /* Fixed aspect so both admin + landing use same area */
      aspect-ratio: 3 / 2;
    }
    .nn-preview-media img {
      width:100%;
      height:100%;
      object-fit:contain; /* no crop */
    }
    .nn-preview-badge {
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:.5rem;
      margin-bottom:.25rem;
    }
    .nn-preview-tag {
      font-size:.72rem;
      padding:.15rem .6rem;
      border-radius:999px;
      background:linear-gradient(135deg,
                    rgba(241,114,82,.3),
                    rgba(60,143,73,.22));
      color:#111827;
      font-weight:600;
    }
    .nn-preview-date {
      font-size:.7rem;
      color:var(--nn-muted);
    }
    .nn-preview-title {
      font-size:1rem;
      font-weight:700;
      margin-bottom:.25rem;
      color:var(--nn-deep);
    }
    .nn-preview-body {
      font-size:.82rem;
      color:#4b5563;
    }
    .nn-preview-meta {
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:.75rem;
      margin-top:.6rem;
      font-size:.8rem;
    }
    .nn-preview-meta span {
      color:#4b5563;
      display:inline-flex;
      align-items:center;
      gap:.3rem;
    }
    .nn-preview-link {
      font-size:.8rem;
      display:inline-flex;
      align-items:center;
      gap:.3rem;
      color:var(--nn-primary-alt);
      font-weight:600;
      text-decoration:none;
    }
    .nn-preview-link i {
      font-size:.78rem;
    }

    /* Notice cards list */
    .nn-list-card {
      border-radius:1.2rem;
      border:1px solid rgba(148,163,184,.4);
      background:rgba(255,255,255,.97);
      padding:.85rem 1rem;
      display:flex;
      gap:.9rem;
      align-items:flex-start;
      transition:transform .16s ease, box-shadow .16s ease, border-color .16s ease;
      position:relative;
    }
    .nn-list-card:hover {
      transform:translateY(-2px);
      box-shadow:0 14px 28px rgba(15,23,42,.18);
      border-color:rgba(241,114,82,.85);
    }
    .nn-list-tag {
      font-size:.7rem;
      border-radius:999px;
      padding:.16rem .6rem;
      background:rgba(241,114,82,.18);
      color:#7c2d12;
      font-weight:600;
    }
    .nn-status-pill {
      border-radius:999px;
      padding:.18rem .55rem;
      font-size:.7rem;
      font-weight:600;
      display:inline-flex;
      align-items:center;
      gap:.3rem;
    }
    .nn-status-pill.active {
      background:rgba(60,143,73,.12);
      color:rgb(28,99,44);
      border:1px solid rgba(60,143,73,.55);
    }
    .nn-status-pill.hidden {
      background:rgba(148,163,184,.12);
      color:#4b5563;
      border:1px dashed rgba(148,163,184,.6);
    }
    .nn-thumb {
      width:70px;
      height:70px;
      border-radius:.9rem;
      overflow:hidden;
      flex:0 0 70px;
      background:#020617;
      display:flex;
      align-items:center;
      justify-content:center;
    }
    .nn-thumb img {
      width:100%;
      height:100%;
      object-fit:contain; /* no crop in list too */
    }
    .nn-list-title {
      font-size:.9rem;
      font-weight:600;
      margin-bottom:.2rem;
      color:#111827;
    }
    .nn-list-body {
      font-size:.8rem;
      color:#6b7280;
    }
    .nn-list-meta {
      font-size:.75rem;
      color:#6b7280;
      display:flex;
      flex-wrap:wrap;
      gap:.4rem 1rem;
      margin-top:.2rem;
    }
    .nn-list-meta i {
      color:var(--nn-primary-alt);
    }
    .nn-list-actions .btn {
      font-size:.75rem;
      padding:.2rem .45rem;
      border-radius:.55rem;
    }
    .nn-list-actions .btn-outline-primary {
      border-color:rgba(241,114,82,.7);
      color:var(--nn-primary);
    }
    .nn-list-actions .btn-outline-primary:hover {
      background:var(--nn-primary);
      color:#fff;
    }
    .nn-list-actions .btn-outline-warning {
      border-color:rgba(234,179,8,.7);
      color:#854d0e;
    }
    .nn-list-actions .btn-outline-warning:hover {
      background:rgba(234,179,8,1);
      color:#111827;
    }
    .nn-list-actions .btn-outline-danger {
      border-color:rgba(220,38,38,.8);
      color:#b91c1c;
    }
    .nn-list-actions .btn-outline-danger:hover {
      background:rgba(220,38,38,1);
      color:#fff;
    }

    /* Visibility toggle (Active / Hidden) */
    .nn-toggle-wrap{
      margin-top:.2rem;
      display:flex;
      align-items:center;
      gap:.65rem;
    }
    .nn-toggle-input{
      display:none;
    }
    .nn-toggle{
      position:relative;
      width:52px;
      height:28px;
      border-radius:999px;
      background:linear-gradient(135deg,rgba(148,163,184,.5),rgba(148,163,184,.85));
      box-shadow:inset 0 0 0 1px rgba(148,163,184,.5);
      cursor:pointer;
      transition:.2s ease;
    }
    .nn-toggle-thumb{
      position:absolute;
      top:3px;
      left:3px;
      width:22px;
      height:22px;
      border-radius:999px;
      background:#fff;
      box-shadow:0 6px 12px rgba(15,23,42,.25);
      transition:.2s ease;
    }
    .nn-toggle-input:checked + .nn-toggle{
      background:linear-gradient(135deg,var(--nn-primary),var(--nn-primary-alt));
      box-shadow:0 10px 24px rgba(241,114,82,.55);
    }
    .nn-toggle-input:checked + .nn-toggle .nn-toggle-thumb{
      transform:translateX(24px);
    }
    .nn-toggle-label{
      font-size:.8rem;
      color:var(--nn-muted);
    }
    .nn-toggle-label strong{
      color:var(--nn-primary-alt);
    }

    /* Body toolbar */
    .nn-body-toolbar .btn{
      border-radius:.65rem;
      border:1px solid rgba(148,163,184,.7);
      background:#fff;
      font-size:.75rem;
      padding:.22rem .5rem;
    }
    .nn-body-toolbar .btn i{
      font-size:.75rem;
    }
    .nn-body-toolbar .btn:hover{
      background:rgba(241,114,82,.08);
      border-color:rgba(241,114,82,.7);
    }

    @media (max-width: 991.98px) {
      .nn-preview-card {
        flex-direction:column;
      }
      .nn-preview-media {
        max-height:240px;
      }
    }
  </style>
</head>
<body>
<div class="container py-4 nn-shell">

  <!-- TOP HEADER -->
  <div class="nn-header mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge-soft-nn">
            <i class="fa-solid fa-bell-on me-1"></i> Notice Studio
          </span>
        </div>
        <h1 class="nn-header-title mt-2 mb-1">
          Nurture Nest Notices
        </h1>
        <p class="text-muted mb-0" style="font-size:.85rem;">
          Create and manage the cards that appear in the “Updates &amp; Notices” carousel on the public site.
        </p>
      </div>
      <div class="d-flex flex-column align-items-start align-items-md-end gap-2">
        <button type="button" class="btn btn-nn-ghost btn-sm"
                onclick="window.location='notices.php';">
          <i class="fa-solid fa-plus-circle me-1"></i> New notice
        </button>
        <div class="d-flex flex-wrap gap-2">
          <div class="nn-chip">
            <i class="fa-solid fa-eye"></i> Visible in homepage carousel
          </div>
          <div class="nn-chip nn-chip-ghost">
            <i class="fa-solid fa-image"></i> Recommended size ~ 1200×800 (shown without crop)
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php if ($msg): ?>
    <div class="alert alert-success py-2 mb-3">
      <i class="fa-solid fa-circle-check me-1"></i><?= pstr($msg) ?>
    </div>
  <?php endif; ?>
  <?php if ($err): ?>
    <div class="alert alert-danger py-2 mb-3">
      <i class="fa-solid fa-triangle-exclamation me-1"></i><?= pstr($err) ?>
    </div>
  <?php endif; ?>

  <!-- MAIN GRID: FORM + LIVE PREVIEW -->
  <div class="row g-4 mb-4">
    <!-- FORM -->
    <div class="col-lg-6">
      <div class="card-soft h-100">
        <div class="card-soft-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">
            <?= $edit_notice ? 'Edit Notice #'.(int)$edit_notice['id'] : 'Create Notice' ?>
          </h6>
          <?php if ($edit_notice): ?>
            <span class="badge-soft-nn">
              <i class="fa-solid fa-pencil me-1"></i> Editing
            </span>
          <?php else: ?>
            <span class="badge-soft-nn">
              <i class="fa-solid fa-sparkles me-1"></i> New
            </span>
          <?php endif; ?>
        </div>
        <div class="card-body p-3 p-lg-4">
          <form method="post" enctype="multipart/form-data" id="noticeForm">
            <input type="hidden" name="action" value="<?= $edit_notice ? 'edit' : 'add' ?>">
            <?php if ($edit_notice): ?>
              <input type="hidden" name="id" value="<?= (int)$edit_notice['id'] ?>">
            <?php endif; ?>

            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label mb-1">Tag</label>
                <input type="text" name="tag" class="form-control form-control-sm live-field"
                       data-preview-target="tag"
                       value="<?= pstr($edit_notice['tag'] ?? 'Enrolment') ?>" required>
                <div class="form-text">e.g. Enrolment / Workshop / Weekend fun</div>
              </div>
              <div class="col-md-4">
                <label class="form-label mb-1">Date label</label>
                <input type="date" name="date_label" class="form-control form-control-sm live-field"
                       data-preview-target="date"
                       value="<?= pstr($edit_notice['date_label'] ?? '') ?>">
                <div class="form-text">Select the date shown below the tag.</div>
              </div>
              <div class="col-md-4">
                <label class="form-label mb-1">Sort order</label>
                <?php
                  $currentSort = isset($edit_notice['sort_order']) ? (int)$edit_notice['sort_order'] : 0;
                ?>
                <select name="sort_order" class="form-select form-select-sm">
                  <option value="0" <?= $currentSort === 0 ? 'selected' : '' ?>>Auto (0)</option>
                  <?php for($i=1; $i<=20; $i++): ?>
                    <option value="<?= $i ?>" <?= $currentSort === $i ? 'selected' : '' ?>>
                      <?= $i === 1 ? 'Top priority (1)' : 'Priority '.$i ?>
                    </option>
                  <?php endfor; ?>
                </select>
                <div class="form-text">Lower value appears earlier in the carousel.</div>
              </div>

              <div class="col-md-8">
                <label class="form-label mb-1">Title</label>
                <input type="text" name="title" class="form-control form-control-sm live-field"
                       data-preview-target="title"
                       value="<?= pstr($edit_notice['title'] ?? '') ?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label mb-1">Session</label>
                <select name="meta_text"
                        class="form-select form-select-sm live-field"
                        data-preview-target="meta">
                  <?php
                    $metaSel = $edit_notice['meta_text'] ?? '';
                  ?>
                  <option value="">— None —</option>
                  <option value="Morning" <?= $metaSel === 'Morning' ? 'selected' : '' ?>>Morning</option>
                  <option value="Day" <?= $metaSel === 'Day' ? 'selected' : '' ?>>Day</option>
                  <option value="Evening" <?= $metaSel === 'Evening' ? 'selected' : '' ?>>Evening</option>
                </select>
                <div class="form-text">Quick label under the notice (updates preview in realtime).</div>
              </div>

              <div class="col-12">
  <label class="form-label mb-1 d-flex justify-content-between align-items-center">
    <span>Body</span>

    <!-- Tiny formatting toolbar -->
    <div class="btn-group btn-group-sm" role="group" aria-label="Body formatting">
      <button type="button" class="btn btn-outline-secondary"
              onclick="applyBodyCmd('bold')" title="Bold">
        <i class="fa-solid fa-bold"></i>
      </button>
      <button type="button" class="btn btn-outline-secondary"
              onclick="applyBodyCmd('italic')" title="Italic">
        <i class="fa-solid fa-italic"></i>
      </button>
      <button type="button" class="btn btn-outline-secondary"
              onclick="applyBodyCmd('left')" title="Align left">
        <i class="fa-solid fa-align-left"></i>
      </button>
      <button type="button" class="btn btn-outline-secondary"
              onclick="applyBodyCmd('center')" title="Align center">
        <i class="fa-solid fa-align-center"></i>
      </button>
      <button type="button" class="btn btn-outline-secondary"
              onclick="applyBodyCmd('right')" title="Align right">
        <i class="fa-solid fa-align-right"></i>
      </button>
    </div>
  </label>

  <!-- HIDDEN real field that is submitted to PHP -->
  <textarea name="body"
            id="bodyField"
            class="d-none"><?= pstr($edit_notice['body'] ?? '') ?></textarea>

  <!-- Visible WYSIWYG editor -->
  <div id="bodyEditor"
       class="form-control form-control-sm"
       style="min-height:110px; white-space:pre-wrap;"
       contenteditable="true"></div>

  <div class="form-text">
    Basic formatting supported: <strong>&lt;strong&gt;</strong>, <em>&lt;em&gt;</em>,
    and paragraph alignment (buttons above).
  </div>
</div>

                <textarea name="body" id="bodyField" rows="3"
          class="form-control form-control-sm live-field"
          data-preview-target="body"
          required><?= pstr($edit_notice['body'] ?? '') ?></textarea>
                <div class="form-text">
                  Basic formatting supported: <code>&lt;strong&gt;</code>, <code>&lt;em&gt;</code>, and paragraph alignment (buttons above).
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label mb-1">Button URL / Phone</label>
                <input type="text" name="button_url" class="form-control form-control-sm live-field"
                       data-preview-target="link-url"
                       value="<?= pstr($edit_notice['button_url'] ?? '') ?>"
                       placeholder="https://..., eip-list, or 01888309810">
                <div class="form-text">
                  <ul class="mb-0 ps-3" style="font-size:.78rem;">
                    <li><code>https://...</code> → opens that URL</li>
                    <li><code>01888309810</code> → opens phone dialer (tel:)</li>
                    <li><code>eip-list</code> → becomes <code>yourdomain.com/eip-list</code></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label mb-1">Button Label</label>
                <input type="text" name="button_label" class="form-control form-control-sm live-field"
                       data-preview-target="link-label"
                       value="<?= pstr($edit_notice['button_label'] ?? '') ?>"
                       placeholder="Fill Up The Form">
              </div>

              <div class="col-md-6">
                <label class="form-label mb-1">Meta icon</label>
                <?php $iconSel = $edit_notice['meta_icon'] ?? 'fa-solid fa-clock'; ?>
                <select name="meta_icon"
                        class="form-select form-select-sm live-field"
                        data-preview-target="icon">
                  <option value="fa-solid fa-clock" <?= $iconSel === 'fa-solid fa-clock' ? 'selected' : '' ?>>
                    Clock · Time
                  </option>
                  <option value="fa-solid fa-calendar-days" <?= $iconSel === 'fa-solid fa-calendar-days' ? 'selected' : '' ?>>
                    Calendar · Schedule
                  </option>
                  <option value="fa-solid fa-location-dot" <?= $iconSel === 'fa-solid fa-location-dot' ? 'selected' : '' ?>>
                    Location · Venue
                  </option>
                  <option value="fa-solid fa-users" <?= $iconSel === 'fa-solid fa-users' ? 'selected' : '' ?>>
                    Group · Seats
                  </option>
                  <option value="fa-solid fa-child-reaching" <?= $iconSel === 'fa-solid fa-child-reaching' ? 'selected' : '' ?>>
                    Child · Program
                  </option>
                  <option value="fa-solid fa-star" <?= $iconSel === 'fa-solid fa-star' ? 'selected' : '' ?>>
                    Highlight
                  </option>
                </select>
                <div class="form-text">
                  Pick a Font Awesome icon for the meta line.
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label mb-1">Image</label>
                <input type="file" name="image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp"
                       onchange="previewImage(this)">
                <?php if (!empty($edit_notice['image_path'])): ?>
                  <div class="mt-1 small text-muted">
                    Current:
                    <img src="../<?= pstr($edit_notice['image_path']) ?>" alt="" style="height:38px;border-radius:6px;object-fit:contain;">
                  </div>
                <?php endif; ?>
              </div>

              <div class="col-md-8">
                <label class="form-label mb-1 d-block">Visibility</label>
                <div class="nn-toggle-wrap">
                  <input class="nn-toggle-input live-field" type="checkbox" name="status"
                         id="status" data-preview-target="status"
                         <?= $defaultStatus ? 'checked' : '' ?>>
                  <label class="nn-toggle" for="status">
                    <span class="nn-toggle-thumb"></span>
                  </label>
                  <div class="nn-toggle-label" id="statusHint">
                    <?php if ($defaultStatus): ?>
                      <strong>Visible:</strong> this notice will appear on the website.
                    <?php else: ?>
                      <strong>Hidden:</strong> this notice will not appear on the website.
                    <?php endif; ?>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <button type="submit" class="btn btn-nn-primary btn-sm mt-1">
                  <i class="fa-solid fa-floppy-disk me-1"></i>
                  <?= $edit_notice ? 'Update Notice' : 'Publish Notice' ?>
                </button>
                <?php if ($edit_notice): ?>
                  <a href="notices.php" class="btn btn-nn-ghost btn-sm ms-2 mt-1">
                    <i class="fa-solid fa-circle-plus me-1"></i>Create new
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- LIVE PREVIEW -->
    <div class="col-lg-6">
      <div class="card-soft h-100">
        <div class="card-soft-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">
            Live Preview · Homepage Card
          </h6>
          <span class="badge-soft-nn">
            <i class="fa-solid fa-display me-1"></i> Matches “Updates &amp; Notices”
          </span>
        </div>
        <div class="card-body p-3 p-lg-4">
          <div class="nn-preview-card">
            <div class="nn-preview-main">
              <div class="nn-preview-badge">
                <span class="nn-preview-tag" id="pv-tag">Enrolment</span>
                <span class="nn-preview-date" id="pv-date"><?= date('Y-m-d') ?></span>
              </div>
              <div class="nn-preview-title" id="pv-title">
                EIP 2025 intakes now open
              </div>
              <div class="nn-preview-body" id="pv-body">
                Reserve a seat in our Early Intervention Program for ages 2.5–6 years.
                Small groups, multi-disciplinary support, and parent coaching every month.
              </div>
              <div class="nn-preview-meta">
                <span id="pv-meta">
                  <i class="fa-solid fa-clock me-1" id="pv-icon"></i>Morning
                </span>
                <a href="#" id="pv-link" class="nn-preview-link">
                  Fill Up The Form <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            </div>
            <div class="nn-preview-media">
              <img id="pv-image" src="../assets/img/notice/eip-intake.jpg" alt="Preview">
            </div>
          </div>
          <div class="mt-2 small text-muted">
            <i class="fa-solid fa-circle-info me-1"></i>
            This preview is for reference only.
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- FILTER BAR -->
  <div class="card-soft mb-3">
    <div class="card-soft-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <h6 class="mb-0">
        <i class="fa-solid fa-layer-group me-1"></i> Existing Notices
      </h6>
      <form class="d-flex flex-wrap gap-2 align-items-center" method="get">
        <div class="input-group input-group-sm" style="width:220px;">
          <span class="input-group-text bg-white border-end-0">
            <i class="fa-solid fa-magnifying-glass"></i>
          </span>
          <input type="text" name="q" class="form-control border-start-0"
                 placeholder="Search title or body"
                 value="<?= pstr($searchTerm) ?>">
        </div>
        <select name="tag" class="form-select form-select-sm" style="width:165px;">
          <option value="">All tags</option>
          <?php foreach ($tags as $t): ?>
            <option value="<?= pstr($t) ?>" <?= ($tagFilter === $t ? 'selected' : '') ?>>
              <?= pstr($t) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-nn-ghost btn-sm" type="submit">
          Filter
        </button>
      </form>
    </div>
    <div class="card-body pt-3">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <button class="nn-pill-filter<?= $tagFilter==='' ? ' active' : '' ?>"
                onclick="window.location='notices.php'">
          <i class="fa-solid fa-circle"></i> All
        </button>
        <?php foreach ($tags as $t): ?>
          <button class="nn-pill-filter<?= $tagFilter===$t ? ' active' : '' ?>"
                  onclick="window.location='notices.php?tag=<?= urlencode($t) ?>'">
            <i class="fa-solid fa-tag"></i> <?= pstr($t) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <?php if ($list_res && $list_res->num_rows > 0): ?>
        <div class="row g-3">
          <?php while ($row = $list_res->fetch_assoc()): ?>
            <?php
            $isActive = (int)$row['status'] === 1;
            $bodyPlain = strip_tags($row['body'] ?? '');
            $bodyShort = mb_substr($bodyPlain, 0, 110) . (mb_strlen($bodyPlain) > 110 ? '…' : '');
            ?>
            <div class="col-12 col-md-6 col-xl-4">
              <div class="nn-list-card">
                <div class="nn-thumb">
                  <?php if (!empty($row['image_path'])): ?>
                    <img src="../<?= pstr($row['image_path']) ?>" alt="">
                  <?php else: ?>
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white-50"
                         style="font-size:.75rem;">
                      <i class="fa-solid fa-image"></i>
                    </div>
                  <?php endif; ?>
                </div>
                <div class="flex-grow-1">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="nn-list-tag"><?= pstr($row['tag']) ?></span>
                    <span class="text-muted small"><?= pstr($row['date_label']) ?></span>
                  </div>
                  <div class="nn-list-title">
                    <?= pstr($row['title']) ?>
                  </div>
                  <div class="nn-list-body">
                    <?= pstr($bodyShort) ?>
                  </div>
                  <div class="nn-list-meta">
                    <?php if (!empty($row['meta_text'])): ?>
                      <span>
                        <i class="<?= pstr($row['meta_icon'] ?: 'fa-solid fa-clock') ?> me-1"></i>
                        <?= pstr($row['meta_text']) ?>
                      </span>
                    <?php endif; ?>
                    <?php if (!empty($row['button_url'])): ?>
                      <span>
                        <i class="fa-solid fa-link me-1"></i>
                        <?= pstr($row['button_label'] ?: $row['button_url']) ?>
                      </span>
                    <?php endif; ?>
                  </div>
                  <div class="mt-2 d-flex justify-content-between align-items-center">
                    <span class="nn-status-pill <?= $isActive ? 'active' : 'hidden' ?>">
                      <i class="fa-solid <?= $isActive ? 'fa-eye' : 'fa-eye-slash' ?>"></i>
                      <?= $isActive ? 'Visible' : 'Hidden' ?>
                    </span>
                    <div class="nn-list-actions d-flex gap-1">
                      <a href="notices.php?edit=<?= (int)$row['id'] ?>"
                         class="btn btn-outline-primary btn-sm" title="Edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                      </a>
                      <a href="notices.php?toggle=<?= (int)$row['id'] ?>"
                         class="btn btn-outline-warning btn-sm" title="Toggle visibility">
                        <i class="fa-solid fa-eye-slash"></i>
                      </a>
                      <a href="notices.php?delete=<?= (int)$row['id'] ?>"
                         class="btn btn-outline-danger btn-sm"
                         onclick="return confirm('Delete this notice permanently?');"
                         title="Delete">
                        <i class="fa-solid fa-trash-can"></i>
                      </a>
                    </div>
                  </div>
                </div>
                <div class="position-absolute top-0 start-0 translate-middle-y ms-3"
                     style="font-size:.7rem;color:#9ca3af;">
                  #<?= (int)$row['id'] ?>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="text-center py-4 text-muted">
          <i class="fa-regular fa-bell-slash mb-2" style="font-size:1.5rem;"></i>
          <div>No notices found yet. Create your first notice using the form above.</div>
        </div>
      <?php endif; ?>
    </div>
  </div>

</div>

<script>
  // Helper: smart render of body (plain or simple HTML)
  function renderBodyHTML(value) {
    const pvBody = document.getElementById('pv-body');
    if (!pvBody) return;

    if (!value) {
      pvBody.innerHTML = 'Notice body preview will appear here.';
      return;
    }

    // Detect our simple HTML usage
    const hasHtml = /<\/?(strong|em|p)\b/i.test(value);
    if (hasHtml) {
      pvBody.innerHTML = value;
    } else {
      // Plain text → escape then convert newlines to <br>
      const safe = value
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/\n/g, '<br>');
      pvBody.innerHTML = safe;
    }
  }

  // Live preview sync
  const mapField = (target, value) => {
    switch (target) {
      case 'tag':
        document.getElementById('pv-tag').textContent = value || 'Tag';
        break;
      case 'date':
        document.getElementById('pv-date').textContent = value || '—';
        break;
      case 'title':
        document.getElementById('pv-title').textContent = value || 'Notice title';
        break;
      case 'body':
        renderBodyHTML(value);
        break;
      case 'meta': {
        const metaSpan = document.getElementById('pv-meta');
        const iconEl = document.getElementById('pv-icon');
        metaSpan.innerHTML = '';
        metaSpan.appendChild(iconEl);
        if (value) {
          metaSpan.appendChild(document.createTextNode(' ' + value));
        } else {
          metaSpan.appendChild(document.createTextNode(''));
        }
        break;
      }
      case 'icon': {
        const pvIcon = document.getElementById('pv-icon');
        pvIcon.className = value ? value + ' me-1' : 'fa-solid fa-clock me-1';
        break;
      }
      case 'link-label': {
        const link = document.getElementById('pv-link');
        const icon = link.querySelector('i');
        link.textContent = value || 'Learn more';
        if (icon) {
          link.appendChild(document.createTextNode(' '));
          link.appendChild(icon);
        } else {
          const newIcon = document.createElement('i');
          newIcon.className = 'fa-solid fa-arrow-right';
          link.appendChild(document.createTextNode(' '));
          link.appendChild(newIcon);
        }
        break;
      }
      case 'link-url': {
        const link = document.getElementById('pv-link');
        if (!value) {
          link.href = '#';
          break;
        }
        const trimmed = value.trim();
        const phonePattern = /^(\+?\d[\d\s\-]*)$/;

        // Phone → tel:
        if (!trimmed.toLowerCase().startsWith('tel:') && phonePattern.test(trimmed)) {
          const digits = trimmed.replace(/\s+/g, '');
          link.href = 'tel:' + digits;
        }
        // Slug / relative path (e.g. eip-list) → domain/path
        else if (!/^https?:\/\//i.test(trimmed) && !/^tel:/i.test(trimmed)) {
          const base = (window.location && window.location.origin) ? window.location.origin : '';
          const path = trimmed.startsWith('/') ? trimmed : '/' + trimmed;
          link.href = base + path;
        }
        // Full URL
        else {
          link.href = trimmed;
        }
        break;
      }
      case 'status': {
        const checkbox = document.getElementById('status');
        const checked = checkbox && checkbox.checked;
        document.getElementById('pv-tag').style.opacity = checked ? '1' : '.55';
        document.getElementById('pv-title').style.opacity = checked ? '1' : '.7';
        document.getElementById('pv-body').style.opacity = checked ? '1' : '.7';
        const hint = document.getElementById('statusHint');
        if (hint) {
          hint.innerHTML = checked
            ? '<strong>Visible:</strong> this notice will appear on the website.'
            : '<strong>Hidden:</strong> this notice will not appear on the website.';
        }
        break;
      }
    }
  };

  document.querySelectorAll('.live-field').forEach(el => {
    const handler = () => {
      const target = el.dataset.previewTarget;
      if (!target) return;
      if (el.type === 'checkbox') {
        mapField(target, el.checked ? '1' : '0');
      } else {
        mapField(target, el.value);
      }
    };
    el.addEventListener('input', handler);
    if (el.tagName === 'SELECT') el.addEventListener('change', handler);
  });

  function previewImage(input) {
    const file = input.files && input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
      const img = document.getElementById('pv-image');
      img.src = e.target.result;
    };
    reader.readAsDataURL(file);
  }

// Simple formatting for body textarea (no placeholder text)
function formatBody(cmd) {
  // Find the textarea
  const textarea =
    document.getElementById('bodyField') ||
    document.querySelector('textarea[name="body"]');
  if (!textarea) return;

  const start = textarea.selectionStart || 0;
  const end   = textarea.selectionEnd || 0;

  // If nothing is selected, do NOTHING
  if (start === end) {
    return;
  }

  const value    = textarea.value;
  const selected = value.substring(start, end);
  const before   = value.substring(0, start);
  const after    = value.substring(end);

  let openTag = '';
  let closeTag = '';

  if (cmd === 'bold') {
    openTag = '<strong>';
    closeTag = '</strong>';
  } else if (cmd === 'italic') {
    openTag = '<em>';
    closeTag = '</em>';
  } else if (cmd === 'left') {
    openTag = '<p style="text-align:left;">';
    closeTag = '</p>';
  } else if (cmd === 'center') {
    openTag = '<p style="text-align:center;">';
    closeTag = '</p>';
  } else if (cmd === 'right') {
    openTag = '<p style="text-align:right;">';
    closeTag = '</p>';
  }

  // Wrap only the selected text
  const replacement = openTag + selected + closeTag;
  textarea.value = before + replacement + after;

  // Reselect the wrapped text (optional)
  const newStart = before.length;
  const newEnd   = newStart + replacement.length;
  textarea.setSelectionRange(newStart, newEnd);
  textarea.focus();

  // Update live preview
  if (typeof mapField === 'function') {
    mapField('body', textarea.value);
  }
}


  // Initialize preview opacity + hint once on load
  window.addEventListener('DOMContentLoaded', () => {
    const statusInput = document.getElementById('status');
    if (statusInput) {
      mapField('status', statusInput.checked ? '1' : '0');
    }
  });
</script>

</body>
</html>
