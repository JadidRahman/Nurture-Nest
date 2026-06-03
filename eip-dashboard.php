<?php
require_once __DIR__ . '/auth.php';
require_role(['admin','super_admin']); 
function getv($k){ return isset($_GET[$k]) ? trim($_GET[$k]) : ''; }

function column_exists($mysqli, $table, $col){
  $sql = "SELECT COUNT(*) c
          FROM INFORMATION_SCHEMA.COLUMNS
          WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = ?
            AND COLUMN_NAME = ?";
  $st = $mysqli->prepare($sql);
  if(!$st) return false;
  $st->bind_param('ss', $table, $col);
  $st->execute();
  $row = $st->get_result()->fetch_assoc();
  $st->close();
  return (int)($row['c'] ?? 0) > 0;
}

$hasGender = column_exists($mysqli, 'eip_applications', 'gender');

// ================== FILTERS ==================
$from  = getv('from');
$to    = getv('to');
$range = getv('range'); // quick: 7, 30, 90
$year  = getv('year');  // ex: 2025

if ($range && !$from && !$to) {
  $to = date('Y-m-d');
  $from = date('Y-m-d', strtotime("-{$range} days"));
}

$hasDateFilter = ($from !== '' || $to !== '' || $year !== '');
$where = "WHERE 1 ";
$params = [];
$types  = "";

if ($year !== '') {
  $where .= " AND YEAR(created_at) = ?";
  $params[] = $year;
  $types .= "i";
} else {
  if ($from !== '') { $where .= " AND DATE(created_at) >= ?"; $params[] = $from; $types .= "s"; }
  if ($to   !== '') { $where .= " AND DATE(created_at) <= ?"; $params[] = $to;   $types .= "s"; }
}

// ================== QUERY HELPERS ==================
function fetch_one($mysqli, $sql, $types="", $params=[]){
  $st = $mysqli->prepare($sql);
  if($types && $params){
    $st->bind_param($types, ...$params);
  }
  $st->execute();
  $res = $st->get_result();
  $row = $res ? $res->fetch_assoc() : [];
  if($res) $res->free();
  $st->close();
  return $row ?: [];
}

function fetch_all($mysqli, $sql, $types="", $params=[]){
  $out = [];
  $st = $mysqli->prepare($sql);
  if($types && $params){
    $st->bind_param($types, ...$params);
  }
  $st->execute();
  $res = $st->get_result();
  if($res){
    while($r = $res->fetch_assoc()) $out[] = $r;
    $res->free();
  }
  $st->close();
  return $out;
}

// ================== KPI ==================
$totalRow  = fetch_one($mysqli, "SELECT COUNT(*) total FROM eip_applications $where", $types, $params);
$totalApps = (int)($totalRow['total'] ?? 0);

$todayRow  = fetch_one($mysqli, "SELECT COUNT(*) c FROM eip_applications $where AND DATE(created_at)=CURDATE()", $types, $params);
$todayApps = (int)($todayRow['c'] ?? 0);

$weekRow   = fetch_one($mysqli, "SELECT COUNT(*) c FROM eip_applications $where AND created_at >= (NOW() - INTERVAL 7 DAY)", $types, $params);
$weekApps  = (int)($weekRow['c'] ?? 0);

$monthRow  = fetch_one($mysqli, "SELECT COUNT(*) c FROM eip_applications $where AND created_at >= (NOW() - INTERVAL 30 DAY)", $types, $params);
$monthApps = (int)($monthRow['c'] ?? 0);

// ================== GENDER KPI COUNTS (FILTER-AWARE) ==================
$maleCount = $femaleCount = 0;
$malePctTotal = $femalePctTotal = 0;

if($hasGender){
  $maleRow = fetch_one(
    $mysqli,
    "SELECT COUNT(*) c FROM eip_applications $where AND gender='Male'",
    $types,
    $params
  );
  $femaleRow = fetch_one(
    $mysqli,
    "SELECT COUNT(*) c FROM eip_applications $where AND gender='Female'",
    $types,
    $params
  );

  $maleCount   = (int)($maleRow['c'] ?? 0);
  $femaleCount = (int)($femaleRow['c'] ?? 0);

  $malePctTotal   = $totalApps > 0 ? round(($maleCount / $totalApps) * 100) : 0;
  $femalePctTotal = $totalApps > 0 ? round(($femaleCount / $totalApps) * 100) : 0;
}

// ================== CHART DATA ==================
function to_chart($rows){
  $labels = [];
  $values = [];
  foreach($rows as $r){
    $labels[] = $r['label'];
    $values[] = (int)$r['value'];
  }
  return [$labels, $values];
}

// Sibling split
$siblingRows = fetch_all($mysqli,
  "SELECT sibling_bpcl label, COUNT(*) value
   FROM eip_applications $where
   GROUP BY sibling_bpcl
   ORDER BY value DESC",
   $types, $params
);

// Gender split (if exists)
$genderRows = [];
if($hasGender){
  $genderRows = fetch_all($mysqli,
    "SELECT COALESCE(NULLIF(gender,''),'Unknown') label, COUNT(*) value
     FROM eip_applications $where
     GROUP BY label
     ORDER BY value DESC",
     $types, $params
  );
}

// Services distribution (approved_service)
$serviceRows = fetch_all($mysqli,
  "SELECT COALESCE(NULLIF(TRIM(approved_service),''),'(Not set)') label, COUNT(*) value
   FROM eip_applications $where
   GROUP BY label
   ORDER BY value DESC",
   $types, $params
);

// Funnel = same services but top 6 only
$funnelRows = array_slice($serviceRows, 0, 6);

// Shift distribution
$shiftRows = fetch_all($mysqli,
  "SELECT COALESCE(NULLIF(TRIM(shift),''),'(Not set)') label, COUNT(*) value
   FROM eip_applications $where
   GROUP BY label
   ORDER BY value DESC",
   $types, $params
);

// Monthly trend
$trendRows = fetch_all($mysqli,
  "SELECT DATE_FORMAT(created_at,'%Y-%m') label, COUNT(*) value
   FROM eip_applications $where
   GROUP BY label
   ORDER BY label ASC",
   $types, $params
);

// Age buckets
$ageRows = fetch_all($mysqli,
  "SELECT
     CASE
       WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) < 3 THEN 'Under 3'
       WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 3 AND 4 THEN '3-4'
       WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 5 AND 6 THEN '5-6'
       ELSE 'Above 6'
     END label,
     COUNT(*) value
   FROM eip_applications $where
   GROUP BY label
   ORDER BY FIELD(label,'Under 3','3-4','5-6','Above 6')",
   $types, $params
);

// Recent 10 apps
$recentRows = fetch_all($mysqli,
  "SELECT id, id_no, student_name, gender, dob, approved_service, shift, sibling_bpcl, emergency_contact, created_at
   FROM eip_applications $where
   ORDER BY id DESC
   LIMIT 10",
   $types, $params
);

// Heatmap Day x Shift
$heatRows = fetch_all($mysqli,
  "SELECT
      DAYNAME(created_at) as day_label,
      COALESCE(NULLIF(TRIM(shift),''),'(Not set)') as shift_label,
      COUNT(*) as value
   FROM eip_applications $where
   GROUP BY day_label, shift_label",
   $types, $params
);

$daysOrder = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
$shiftLabels = [];
$heatMap = [];

foreach ($heatRows as $hr) {
  $d = $hr['day_label'];
  $s = $hr['shift_label'];
  $v = (int)$hr['value'];
  $shiftLabels[$s] = true;
  $heatMap[$d][$s] = $v;
}
$shiftLabels = array_keys($shiftLabels);
if (empty($shiftLabels)) $shiftLabels = ['(Not set)'];

// max for color scaling
$heatMax = 0;
foreach ($daysOrder as $d) {
  foreach ($shiftLabels as $s) {
    $heatMax = max($heatMax, (int)($heatMap[$d][$s] ?? 0));
  }
}

// years for dropdown
$yearRows = fetch_all($mysqli, "SELECT DISTINCT YEAR(created_at) y FROM eip_applications ORDER BY y DESC");
$years = array_map(fn($r)=>$r['y'], $yearRows);

// Json chart arrays
list($sibL, $sibV) = to_chart($siblingRows);
list($svcL, $svcV) = to_chart($serviceRows);
list($fL, $fV)     = to_chart($funnelRows);
list($shfL, $shfV) = to_chart($shiftRows);
list($trnL, $trnV) = to_chart($trendRows);
list($ageL, $ageV) = to_chart($ageRows);

$genL = $genV = [];
if($hasGender){
  list($genL, $genV) = to_chart($genderRows);
}

// ================== AVG AGE BY GENDER (FILTER-AWARE) ==================
$avgMaleAge = $avgFemaleAge = null;
$avgAgeLabels = $avgAgeValues = [];

if($hasGender){
  $avgAgeRows = fetch_all($mysqli,
    "SELECT
        gender,
        AVG(TIMESTAMPDIFF(YEAR, dob, CURDATE())) AS avg_age
     FROM eip_applications
     $where
     AND dob IS NOT NULL AND dob <> '0000-00-00'
     AND gender IN ('Male','Female')
     GROUP BY gender",
    $types, $params
  );

  $avgMap = ['Male'=>null,'Female'=>null];
  foreach($avgAgeRows as $r){
    $g = $r['gender'];
    $avgMap[$g] = $r['avg_age'] !== null ? round((float)$r['avg_age'], 2) : null;
  }
  $avgMaleAge   = $avgMap['Male'];
  $avgFemaleAge = $avgMap['Female'];

  // chart arrays
  $avgAgeLabels = ['Male', 'Female'];
  $avgAgeValues = [
    $avgMaleAge   !== null ? (float)$avgMaleAge   : 0,
    $avgFemaleAge !== null ? (float)$avgFemaleAge : 0
  ];
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>EIP Admin Dashboard – Nurture Nest</title>

  <!-- Bootstrap + FA -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --nn-orange: rgb(241,114,82);
      --nn-green: rgb(60,143,73);
      --nn-deep: #13213d;
      --nn-muted: #6b7084;
      --nn-bg: radial-gradient(circle at top left, #ffe8f3 0, #f5f7ff 30%, #eef3ff 60%, #fefeff 100%);
      --card: rgba(255,255,255,0.98);
      --border: rgba(255,255,255,0.6);
      --soft: rgba(241,114,82,0.12);
      --softg: rgba(60,143,73,0.12);
    }

    body{
      font-family: "Poppins", system-ui, -apple-system, "Segoe UI", sans-serif;
      background: var(--nn-bg);
      color:#1b1f36;
      min-height:100vh;
    }
    .dash-shell{ max-width: 1250px; margin:0 auto; }

    .dash-header{
      background: linear-gradient(100deg, rgba(241,114,82,0.12), rgba(60,143,73,0.10));
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 1rem 1.2rem;
      box-shadow: 0 12px 32px rgba(16,24,48,0.12);
      backdrop-filter: blur(12px);
    }
    .brand{ display:flex; align-items:center; gap:.8rem; }
    .brand img{ height:54px; width:auto; }
    .brand-title{ font-weight:800; color:var(--nn-deep); }
    .brand-sub{ font-size:.8rem; color:var(--nn-muted); margin-top:-2px; }

    .kpi-card{
      background: var(--card);
      border:1px solid var(--border);
      border-radius:18px;
      padding:1rem 1rem;
      box-shadow:0 12px 30px rgba(16,24,48,0.12);
      position:relative;
      overflow:hidden;
      height:100%;
    }
    .kpi-card::after{
      content:"";
      position:absolute; inset:auto -30% -50% auto;
      width:260px; height:260px; border-radius:50%;
      background: radial-gradient(circle, var(--soft), transparent 60%);
      transform: translate(30%,30%);
    }
    .kpi-top{ display:flex; justify-content:space-between; align-items:center; margin-bottom:.3rem; }
    .kpi-ico{
      width:42px; height:42px; border-radius: 12px;
      display:grid; place-items:center; color:#fff;
      background: linear-gradient(135deg, var(--nn-orange), #ff8b6f);
      box-shadow:0 8px 18px rgba(241,114,82,0.35);
    }
    .kpi-title{
      font-size:.82rem; color:var(--nn-muted); font-weight:700; letter-spacing:.06em; text-transform:uppercase;
    }
    .kpi-number{ font-size:1.8rem; font-weight:800; color:var(--nn-deep); line-height:1; }
    .kpi-foot{ font-size:.78rem; color:var(--nn-muted); }

    .filter-card{
      background: var(--card);
      border:1px solid var(--border);
      border-radius:18px;
      padding:1rem;
      box-shadow:0 10px 24px rgba(16,24,48,0.10);
    }
    .filter-label{
      font-size:.72rem; font-weight:800; color:var(--nn-muted);
      text-transform:uppercase; letter-spacing:.08em;
    }
    .filter-input{ border-radius:999px; font-size:.9rem; }
    .btn-apply{
      border-radius:999px; font-weight:800; font-size:.9rem; color:#fff; border:none;
      background: linear-gradient(135deg, var(--nn-orange), #ff8b6f);
      box-shadow:0 10px 20px rgba(241,114,82,0.35);
    }
    .btn-apply:hover{ filter:brightness(1.03); color:#fff; }
    .btn-clear{ border-radius:999px; font-weight:600; font-size:.9rem; }
    .btn-quick{
      border-radius:999px; font-size:.8rem; font-weight:800;
      background: var(--softg); color: var(--nn-green);
      border:1px dashed rgba(60,143,73,0.5);
    }
    .btn-download{
      border-radius:999px; font-size:.78rem; font-weight:800;
      background:#f5f6fb; color:#374151; border:1px solid rgba(15,23,42,0.08);
    }

    .chart-card{
      background: var(--card);
      border:1px solid rgba(15,23,42,0.08);
      border-radius:18px;
      padding:1rem 1rem .7rem;
      box-shadow:0 12px 30px rgba(16,24,48,0.12);
      height:100%;
      position:relative;
    }
    .chart-title{
      font-weight:800; color:var(--nn-deep);
      font-size:1rem; display:flex; align-items:center; gap:.5rem;
      margin-bottom:.6rem;
    }
    .chart-title i{ color:var(--nn-orange); }
    .chart-sub{ font-size:.78rem; color:var(--nn-muted); margin-top:-4px; }

    .recent-card{
      background: var(--card);
      border:1px solid rgba(15,23,42,0.08);
      border-radius:18px;
      padding:1rem;
      box-shadow:0 12px 30px rgba(16,24,48,0.12);
    }
    .recent-table th{
      font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:var(--nn-muted);
    }
    .recent-table td{ font-size:.9rem; }
    .badge-soft{
      background:#f5f6fb; color:var(--nn-muted); border-radius:999px; padding:.25rem .6rem; font-size:.75rem;
      display:inline-flex; align-items:center; gap:.35rem;
    }
    .badge-soft .dot{ width:8px;height:8px;border-radius:50%; display:inline-block; background: var(--nn-orange); }
    .badge-green .dot{ background: var(--nn-green); }

    .link-chip{
      border-radius:999px; font-size:.82rem; font-weight:800;
      padding:.5rem .9rem; text-decoration:none; display:inline-flex; gap:.4rem; align-items:center;
      background: rgba(241,114,82,0.1); color: #b53c1e;
      border:1px dashed rgba(241,114,82,0.45);
    }
    .link-chip:hover{ filter:brightness(1.02); }

    /* UNIQUE LOGOUT BUTTON */
    .logout-chip{
      border-radius:999px;
      font-size:.82rem;
      font-weight:900;
      padding:.55rem .95rem;
      text-decoration:none;
      display:inline-flex;
      gap:.45rem;
      align-items:center;
      color:#fff;
      background: linear-gradient(135deg, #ff6b6b, var(--nn-orange));
      border:1px solid rgba(255,255,255,0.8);
      box-shadow:0 10px 22px rgba(255,107,107,0.35);
      position:relative;
      overflow:hidden;
    }
    .logout-chip::after{
      content:"";
      position:absolute; inset:-40% -20% auto auto;
      width:200px; height:200px; border-radius:50%;
      background: radial-gradient(circle, rgba(255,255,255,0.45), transparent 60%);
      transform: translate(35%,-35%);
    }
    .logout-chip:hover{
      color:#fff;
      filter:brightness(1.05);
      transform: translateY(-1px);
      box-shadow:0 14px 28px rgba(255,107,107,0.45);
    }

    /* ===== Avg Age Unique Section ===== */
    .avg-age-wrap{
      background: var(--card);
      border:1px solid rgba(15,23,42,0.08);
      border-radius:18px;
      padding:1rem;
      box-shadow:0 12px 30px rgba(16,24,48,0.12);
      height:100%;
      position:relative;
    }

    .avg-age-head{
      font-weight:800; color:var(--nn-deep);
      font-size:1rem; display:flex; align-items:center; gap:.5rem;
      margin-bottom:.4rem;
    }
    .avg-age-head i{ color:var(--nn-orange); }
    .avg-age-sub{ font-size:.78rem; color:var(--nn-muted); margin-bottom:.6rem; }

    /* Heatmap cards */
    .age-heat-grid{
      display:grid;
      grid-template-columns: repeat(2,1fr);
      gap:.8rem;
      margin-top:.5rem;
    }

    .age-heat-card{
      border-radius:16px;
      padding:1rem;
      background:#fff;
      border:1px dashed rgba(15,23,42,0.10);
      position:relative;
      overflow:hidden;
    }

    .age-heat-card::after{
      content:"";
      position:absolute; inset:auto -30% -60% auto;
      width:240px;height:240px;border-radius:50%;
      opacity:.85;
    }

    .age-heat-card.male::after{
      background: radial-gradient(circle, rgba(59,130,246,0.18), transparent 60%);
    }
    .age-heat-card.female::after{
      background: radial-gradient(circle, rgba(236,72,153,0.18), transparent 60%);
    }

    .age-heat-title{
      font-size:.8rem; font-weight:800; letter-spacing:.06em;
      text-transform:uppercase; color:var(--nn-muted);
    }

    .age-heat-value{
      font-size:1.9rem; font-weight:900; color:var(--nn-deep);
      line-height:1; margin-top:.25rem;
    }

    .age-heat-meta{
      font-size:.78rem; color:var(--nn-muted);
      margin-top:.4rem;
    }

    /* mini “heat bar” under each card */
    .heat-bar{
      height:10px; border-radius:999px; background:#f3f4f6; overflow:hidden;
      margin-top:.6rem;
      border:1px solid rgba(15,23,42,0.06);
    }
    .heat-bar > span{
      display:block; height:100%; border-radius:999px;
    }
    .heat-bar.male > span{
      background: linear-gradient(90deg, rgba(59,130,246,0.25), rgba(59,130,246,1));
    }
    .heat-bar.female > span{
      background: linear-gradient(90deg, rgba(236,72,153,0.25), rgba(236,72,153,1));
    }

    /* Heatmap */
    .heat-wrap{ overflow:auto; border-radius:14px; }
    .heat-table{
      width:100%; border-collapse:collapse; font-size:.86rem; min-width:720px;
    }
    .heat-table th{
      position:sticky; top:0; z-index:2;
      background:#fff; font-size:.75rem; text-transform:uppercase; letter-spacing:.08em; color:var(--nn-muted);
      padding:.6rem .7rem; border-bottom:1px solid rgba(15,23,42,0.08);
    }
    .heat-table td{
      padding:.55rem .7rem; border-bottom:1px solid rgba(15,23,42,0.06); text-align:center;
      font-weight:700;
    }
    .heat-day{
      text-align:left !important; font-weight:800; color:#0f172a; background:#fff;
    }
    .heat-legend{
      font-size:.78rem; color:var(--nn-muted);
    }

    .clickable-hint{
      position:absolute; right:12px; top:12px;
      font-size:.72rem; color:var(--nn-muted);
      background:#fff; padding:.2rem .6rem; border-radius:999px; border:1px dashed rgba(15,23,42,0.1);
    }

    /* ===== Gender KPI UNIQUE CARD ===== */
    .gender-kpi-card{
      background: var(--card);
      border:1px solid rgba(15,23,42,0.08);
      border-radius:18px;
      padding:1rem 1rem;
      box-shadow:0 12px 30px rgba(16,24,48,0.12);
      position:relative;
      overflow:hidden;
    }

    .gender-kpi-card::after{
      content:"";
      position:absolute; inset:auto -35% -70% auto;
      width:320px;height:320px;border-radius:50%;
      background: radial-gradient(circle, var(--soft), transparent 60%);
      transform: translate(35%,35%);
      opacity:.9;
    }

    .gender-kpi-head{
      display:flex; align-items:center; justify-content:space-between;
      margin-bottom:.7rem;
    }

    .gender-kpi-title{
      font-weight:800; color:var(--nn-deep);
      font-size:1rem; display:flex; align-items:center; gap:.5rem;
    }
    .gender-kpi-title i{ color:var(--nn-orange); }

    .gender-kpi-sub{
      font-size:.78rem; color:var(--nn-muted);
      margin-top:-2px;
    }

    .gender-kpi-grid{
      display:grid;
      grid-template-columns: repeat(2, minmax(0,1fr));
      gap:.9rem;
    }

    .gender-tile{
      border-radius:16px;
      padding:1rem;
      background:#fff;
      border:1px dashed rgba(15,23,42,0.10);
      position:relative;
      overflow:hidden;
      cursor:pointer;
      transition:.15s ease;
    }
    .gender-tile:hover{
      transform: translateY(-2px);
      box-shadow:0 10px 22px rgba(16,24,48,0.10);
    }

    .gender-tile::after{
      content:"";
      position:absolute; inset:auto -35% -70% auto;
      width:240px;height:240px;border-radius:50%;
      opacity:.9;
    }
    .gender-tile.male::after{
      background: radial-gradient(circle, rgba(59,130,246,0.18), transparent 60%);
    }
    .gender-tile.female::after{
      background: radial-gradient(circle, rgba(236,72,153,0.18), transparent 60%);
    }

    .gender-tile-top{
      display:flex; align-items:center; justify-content:space-between;
    }

    .gender-ico{
      width:44px;height:44px;border-radius:14px;
      display:grid;place-items:center;color:#fff;
      font-size:1.1rem;font-weight:800;
    }
    .gender-ico.male{
      background: linear-gradient(135deg, rgba(59,130,246,1), rgba(37,99,235,1));
      box-shadow:0 8px 18px rgba(59,130,246,0.35);
    }
    .gender-ico.female{
      background: linear-gradient(135deg, rgba(236,72,153,1), rgba(219,39,119,1));
      box-shadow:0 8px 18px rgba(236,72,153,0.35);
    }

    .gender-label{
      font-size:.8rem; font-weight:800; letter-spacing:.06em;
      text-transform:uppercase; color:var(--nn-muted);
    }

    .gender-value{
      font-size:2rem; font-weight:900; color:var(--nn-deep);
      line-height:1; margin-top:.25rem;
    }

    .gender-meta{
      font-size:.78rem; color:var(--nn-muted);
      margin-top:.35rem;
    }

    /* progress pill */
    .gender-bar{
      height:10px;border-radius:999px;background:#f3f4f6;overflow:hidden;
      margin-top:.65rem;border:1px solid rgba(15,23,42,0.06);
    }
    .gender-bar > span{
      display:block;height:100%;border-radius:999px;
    }
    .gender-bar.male > span{
      background: linear-gradient(90deg, rgba(59,130,246,0.25), rgba(59,130,246,1));
    }
    .gender-bar.female > span{
      background: linear-gradient(90deg, rgba(236,72,153,0.25), rgba(236,72,153,1));
    }

    @media (max-width: 575.98px){
      .gender-kpi-grid{ grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="container py-3 dash-shell">

    <!-- HEADER -->
    <div class="dash-header mb-3">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <div class="brand">
          <img src="images/ATI_NN.png" alt="Nurture Nest">
          <div>
            <div class="brand-title">EIP Admin Dashboard</div>
            <div class="brand-sub">Early Intervention Programme · Insights & statistics</div>
          </div>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
          <a class="link-chip" href="eiplist">
            <i class="fa-regular fa-folder-open"></i> Applications List
          </a>

          <!-- NOTICE STUDIO BUTTON ADDED -->
          <a class="link-chip" href="notices">
            <i class="fa-regular fa-bell"></i> Notice Studio
          </a>

          <a class="link-chip" href="eip" target="_blank">
            <i class="fa-regular fa-square-plus"></i> New Enrolment Form
          </a>
          <a class="logout-chip" href="logout" onclick="return confirm('Logout from admin panel?');">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
          </a>
        </div>
      </div>
    </div>

    <!-- FILTERS -->
    <div class="filter-card mb-3">
      <form method="get" class="row g-2 align-items-end">
        <div class="col-6 col-md-3">
          <label class="filter-label" for="from">From (Created)</label>
          <input type="date" id="from" name="from" class="form-control filter-input" value="<?= h($from) ?>">
        </div>
        <div class="col-6 col-md-3">
          <label class="filter-label" for="to">To (Created)</label>
          <input type="date" id="to" name="to" class="form-control filter-input" value="<?= h($to) ?>">
        </div>

        <div class="col-12 col-md-2">
          <label class="filter-label" for="year">Or Year</label>
          <select id="year" name="year" class="form-select filter-input">
            <option value="">All years</option>
            <?php foreach($years as $yy): ?>
              <option value="<?= h($yy) ?>" <?= (string)$yy === $year ? 'selected' : '' ?>><?= h($yy) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-12 col-md-2 d-flex gap-2">
          <button class="btn btn-apply w-100" type="submit">
            <i class="fa-solid fa-filter me-1"></i> Apply
          </button>
          <a class="btn btn-outline-secondary btn-clear w-100" href="dashboard">Clear</a>
        </div>

        <div class="col-12 col-md-2 d-flex gap-2 flex-wrap justify-content-md-end">
          <a class="btn btn-quick" href="dashboard?range=7">7d</a>
          <a class="btn btn-quick" href="dashboard?range=30">30d</a>
          <a class="btn btn-quick" href="dashboard?range=90">90d</a>
        </div>
      </form>

      <?php if($hasDateFilter): ?>
        <div class="mt-2 small text-muted">
          Showing data
          <?php if($year): ?>for <strong><?= h($year) ?></strong><?php else: ?>
            <?php if($from): ?>from <strong><?= h($from) ?></strong><?php endif; ?>
            <?php if($from && $to): ?> to <?php endif; ?>
            <?php if($to): ?><strong><?= h($to) ?></strong><?php endif; ?>.
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- KPIs -->
    <div class="row g-3 mb-3">
      <div class="col-6 col-lg-3">
        <div class="kpi-card">
          <div class="kpi-top">
            <div class="kpi-title">Total Applications</div>
            <div class="kpi-ico"><i class="fa-solid fa-users"></i></div>
          </div>
          <div class="kpi-number"><?= $totalApps ?></div>
          <div class="kpi-foot">All records<?= $hasDateFilter ? ' (filtered)' : '' ?></div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="kpi-card">
          <div class="kpi-top">
            <div class="kpi-title">Today</div>
            <div class="kpi-ico" style="background:linear-gradient(135deg,var(--nn-green),#55c46a)">
              <i class="fa-regular fa-calendar-check"></i>
            </div>
          </div>
          <div class="kpi-number"><?= $todayApps ?></div>
          <div class="kpi-foot">Submitted today</div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="kpi-card">
          <div class="kpi-top">
            <div class="kpi-title">Last 7 Days</div>
            <div class="kpi-ico"><i class="fa-solid fa-chart-line"></i></div>
          </div>
          <div class="kpi-number"><?= $weekApps ?></div>
          <div class="kpi-foot">Weekly intake</div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="kpi-card">
          <div class="kpi-top">
            <div class="kpi-title">Last 30 Days</div>
            <div class="kpi-ico"><i class="fa-solid fa-signal"></i></div>
          </div>
          <div class="kpi-number"><?= $monthApps ?></div>
          <div class="kpi-foot">Monthly intake</div>
        </div>
      </div>
    </div>

    <?php if($hasGender): ?>
      <!-- GENDER KPI UNIQUE CARD (Male vs Female) -->
      <div class="row g-3 mb-3">
        <div class="col-12">
          <div class="gender-kpi-card">
            <div class="gender-kpi-head">
              <div>
                <div class="gender-kpi-title">
                  <i class="fa-solid fa-venus-mars"></i> Gender Statistics
                </div>
                <div class="gender-kpi-sub">
                  Male & Female counts (auto-updated by filters)
                </div>
              </div>
              <div class="small text-muted fw-semibold">
                Total: <?= $totalApps ?>
              </div>
            </div>

            <div class="gender-kpi-grid">
              <!-- Male Tile -->
              <div class="gender-tile male" onclick="openListWithHint('gender:Male')">
                <div class="gender-tile-top">
                  <div class="gender-label">
                    <i class="fa-solid fa-mars me-1 text-primary"></i> Male
                  </div>
                  <div class="gender-ico male"><i class="fa-solid fa-mars"></i></div>
                </div>
                <div class="gender-value"><?= $maleCount ?></div>
                <div class="gender-bar male">
                  <span style="width:<?= $malePctTotal ?>%"></span>
                </div>
                <div class="gender-meta">
                  <?= $malePctTotal ?>% of total<?= $hasDateFilter ? ' (filtered)' : '' ?>
                </div>
              </div>

              <!-- Female Tile -->
              <div class="gender-tile female" onclick="openListWithHint('gender:Female')">
                <div class="gender-tile-top">
                  <div class="gender-label">
                    <i class="fa-solid fa-venus me-1" style="color:#ec4899"></i> Female
                  </div>
                  <div class="gender-ico female"><i class="fa-solid fa-venus"></i></div>
                </div>
                <div class="gender-value"><?= $femaleCount ?></div>
                <div class="gender-bar female">
                  <span style="width:<?= $femalePctTotal ?>%"></span>
                </div>
                <div class="gender-meta">
                  <?= $femalePctTotal ?>% of total<?= $hasDateFilter ? ' (filtered)' : '' ?>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- AVG AGE (Unique Bars + Heat Cards) -->
    <?php if($hasGender): ?>
      <div class="row g-3 mb-3">
        <!-- Unique Horizontal Bar Chart -->
        <div class="col-lg-6">
          <div class="avg-age-wrap">
            <div class="avg-age-head">
              <i class="fa-solid fa-chart-column"></i> Average Age by Gender
            </div>
            <div class="avg-age-sub">
              Filter-aware average from DOB.
            </div>
            <canvas id="avgAgeChart" height="170"></canvas>
          </div>
        </div>

        <!-- Heatmap Style Cards -->
        <div class="col-lg-6">
          <div class="avg-age-wrap">
            <div class="avg-age-head">
              <i class="fa-solid fa-fire-flame-curved"></i> Age Heat Cards
            </div>
            <div class="avg-age-sub">
              Visual intensity shows higher average.
            </div>
            <?php
              $maxAvg = max($avgAgeValues) ?: 1;
              $malePct   = $avgMaleAge   !== null ? round(($avgMaleAge / $maxAvg)*100)   : 0;
              $femalePct = $avgFemaleAge !== null ? round(($avgFemaleAge / $maxAvg)*100) : 0;
            ?>
            <div class="age-heat-grid">
              <div class="age-heat-card male">
                <div class="age-heat-title"><i class="fa-solid fa-mars me-1 text-primary"></i> Male Avg</div>
                <div class="age-heat-value">
                  <?= $avgMaleAge !== null ? h($avgMaleAge) : '—' ?><span style="font-size:1rem;color:var(--nn-muted)"> yrs</span>
                </div>
                <div class="heat-bar male"><span style="width:<?= $malePct ?>%"></span></div>
                <div class="age-heat-meta"><?= $hasDateFilter ? 'Filtered range' : 'All records' ?></div>
              </div>

              <div class="age-heat-card female">
                <div class="age-heat-title"><i class="fa-solid fa-venus me-1" style="color:#ec4899"></i> Female Avg</div>
                <div class="age-heat-value">
                  <?= $avgFemaleAge !== null ? h($avgFemaleAge) : '—' ?><span style="font-size:1rem;color:var(--nn-muted)"> yrs</span>
                </div>
                <div class="heat-bar female"><span style="width:<?= $femalePct ?>%"></span></div>
                <div class="age-heat-meta"><?= $hasDateFilter ? 'Filtered range' : 'All records' ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- CHARTS ROW 1 -->
    <div class="row g-3 mb-3">
      <div class="col-lg-7">
        <div class="chart-card">
          <div class="clickable-hint"><i class="fa-regular fa-hand-pointer me-1"></i>click points to open list</div>
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
              <div class="chart-title">
                <i class="fa-solid fa-wave-square"></i> Applications Trend (by month)
              </div>
              <div class="chart-sub">Click any month to open list for that month.</div>
            </div>
            <button class="btn btn-download" type="button" onclick="downloadChart('trendChart','trend')">
              <i class="fa-regular fa-image me-1"></i>PNG
            </button>
          </div>
          <canvas id="trendChart" height="115"></canvas>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="chart-card h-100">
          <div class="clickable-hint"><i class="fa-regular fa-hand-pointer me-1"></i>click bars to filter</div>
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
              <div class="chart-title">
                <i class="fa-solid fa-puzzle-piece"></i> Services Distribution
              </div>
              <div class="chart-sub">Click a bar to open list for that service.</div>
            </div>
            <button class="btn btn-download" type="button" onclick="downloadChart('serviceChart','services')">
              <i class="fa-regular fa-image me-1"></i>PNG
            </button>
          </div>
          <canvas id="serviceChart" height="170"></canvas>
        </div>
      </div>
    </div>

    <!-- FUNNEL + HEATMAP -->
    <div class="row g-3 mb-3">
      <div class="col-lg-5">
        <div class="chart-card">
          <div class="chart-title">
            <i class="fa-solid fa-filter-circle-check"></i> Service Funnel (Top 6)
          </div>
          <div class="chart-sub">A quick “pipeline view” of service demand.</div>
          <canvas id="funnelChart" height="220"></canvas>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="chart-card h-100">
          <div class="chart-title">
            <i class="fa-solid fa-table-cells-large"></i> Intake Heatmap (Day × Shift)
          </div>
          <div class="chart-sub">Darker = more applications.</div>

          <div class="heat-wrap mt-2">
            <table class="heat-table">
              <thead>
                <tr>
                  <th style="min-width:120px;text-align:left;">Day</th>
                  <?php foreach($shiftLabels as $s): ?>
                    <th><?= h($s) ?></th>
                  <?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php foreach($daysOrder as $d): ?>
                  <tr>
                    <td class="heat-day"><?= h($d) ?></td>
                    <?php foreach($shiftLabels as $s):
                      $val = (int)($heatMap[$d][$s] ?? 0);
                      $pct = $heatMax > 0 ? ($val / $heatMax) : 0;
                      $bg = "rgba(241,114,82,".(0.10 + 0.55*$pct).")";
                      if ($pct > 0.6) $bg = "rgba(60,143,73,".(0.18 + 0.55*($pct-0.6)/0.4).")";
                    ?>
                      <td style="background:<?= $bg ?>;">
                        <?= $val ?>
                      </td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div class="heat-legend mt-2">
            Peaks show peak demand windows — you can tune staffing and slot planning.
          </div>
        </div>
      </div>
    </div>

    <!-- CHARTS ROW 2 -->
    <div class="row g-3 mb-3">
      <div class="col-md-6 col-lg-4">
        <div class="chart-card">
          <div class="clickable-hint"><i class="fa-regular fa-hand-pointer me-1"></i>click slice to filter</div>
          <div class="chart-title">
            <i class="fa-solid fa-clock"></i> Shift Distribution
          </div>
          <canvas id="shiftChart" height="190"></canvas>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="chart-card">
          <div class="clickable-hint"><i class="fa-regular fa-hand-pointer me-1"></i>click slice to filter</div>
          <div class="chart-title">
            <i class="fa-solid fa-children"></i> Sibling in BPCL
          </div>
          <canvas id="siblingChart" height="190"></canvas>
        </div>
      </div>

      <div class="col-md-12 col-lg-4">
        <div class="chart-card">
          <div class="clickable-hint"><i class="fa-regular fa-hand-pointer me-1"></i>click bar to filter</div>
          <div class="chart-title">
            <i class="fa-solid fa-cake-candles"></i> Age Buckets
          </div>
          <canvas id="ageChart" height="190"></canvas>
        </div>
      </div>
    </div>

    <?php if($hasGender): ?>
    <!-- GENDER + INSIGHTS -->
    <div class="row g-3 mb-3">
      <div class="col-lg-4">
        <div class="chart-card">
          <div class="clickable-hint"><i class="fa-regular fa-hand-pointer me-1"></i>click slice to filter</div>
          <div class="chart-title">
            <i class="fa-solid fa-venus-mars"></i> Gender Split
          </div>
          <canvas id="genderChart" height="190"></canvas>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="chart-card h-100">
          <div class="chart-title">
            <i class="fa-solid fa-bullseye"></i> Quick Insights
          </div>
          <div class="row g-3">
            <div class="col-md-4">
              <div class="badge-soft w-100 justify-content-between">
                <span><span class="dot"></span> Top service</span>
                <strong><?= h($serviceRows[0]['label'] ?? 'N/A') ?></strong>
              </div>
            </div>
            <div class="col-md-4">
              <div class="badge-soft badge-green w-100 justify-content-between">
                <span><span class="dot"></span> Top shift</span>
                <strong><?= h($shiftRows[0]['label'] ?? 'N/A') ?></strong>
              </div>
            </div>
            <div class="col-md-4">
              <div class="badge-soft w-100 justify-content-between">
                <span><span class="dot"></span> Gender majority</span>
                <strong><?= h($genderRows[0]['label'] ?? 'N/A') ?></strong>
              </div>
            </div>
          </div>
          <div class="mt-3 small text-muted">
            Updated automatically based on filters.
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- RECENT -->
    <div class="recent-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="chart-title mb-0">
          <i class="fa-regular fa-clock"></i> Recent Applications
        </div>
        <a href="eiplist<?= $hasDateFilter ? '?from='.urlencode($from).'&to='.urlencode($to) : '' ?>"
           class="btn btn-sm btn-outline-primary rounded-pill">
          View all
        </a>
      </div>

      <div class="table-responsive">
        <table class="table recent-table align-middle mb-0">
          <thead>
          <tr>
            <th>ID</th>
            <th>Student</th>
            <?php if($hasGender): ?><th>Gender</th><?php endif; ?>
            <th>DOB</th>
            <th>Service</th>
            <th>Shift</th>
            <th>Sibling</th>
            <th>Emergency</th>
            <th>Submitted</th>
          </tr>
          </thead>
          <tbody>
          <?php if(empty($recentRows)): ?>
            <tr><td colspan="9" class="text-center text-muted py-4">No records found.</td></tr>
          <?php else: foreach($recentRows as $r): ?>
            <tr>
              <td><?= h($r['id_no'] ?: '#'.$r['id']) ?></td>
              <td class="fw-semibold"><?= h($r['student_name']) ?></td>
              <?php if($hasGender): ?><td><?= h($r['gender'] ?: '—') ?></td><?php endif; ?>
              <td><?= h($r['dob']) ?></td>
              <td><?= h($r['approved_service'] ?: '—') ?></td>
              <td><?= h($r['shift'] ?: '—') ?></td>
              <td><?= h($r['sibling_bpcl'] ?: 'No') ?></td>
              <td><?= h($r['emergency_contact'] ?: '—') ?></td>
              <td><?= h(date('d M Y, h:i A', strtotime($r['created_at']))) ?></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="text-center small text-muted mt-3">
      Nurture Nest · EIP Dashboard
    </div>

  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <script>
    const trendLabels  = <?= json_encode($trnL) ?>;
    const trendValues  = <?= json_encode($trnV) ?>;

    const serviceLabels = <?= json_encode($svcL) ?>;
    const serviceValues = <?= json_encode($svcV) ?>;

    const funnelLabels = <?= json_encode($fL) ?>;
    const funnelValues = <?= json_encode($fV) ?>;

    const shiftLabels = <?= json_encode($shfL) ?>;
    const shiftValues = <?= json_encode($shfV) ?>;

    const siblingLabels = <?= json_encode($sibL) ?>;
    const siblingValues = <?= json_encode($sibV) ?>;

    const ageLabels = <?= json_encode($ageL) ?>;
    const ageValues = <?= json_encode($ageV) ?>;

    <?php if($hasGender): ?>
    const genderLabels = <?= json_encode($genL) ?>;
    const genderValues = <?= json_encode($genV) ?>;

    const avgAgeLabels = <?= json_encode($avgAgeLabels) ?>;
    const avgAgeValues = <?= json_encode($avgAgeValues) ?>;
    <?php endif; ?>

    const baseListUrl = new URL('eiplist', window.location.href);
    const currentParams = new URLSearchParams(window.location.search);
    if(currentParams.get('from')) baseListUrl.searchParams.set('from', currentParams.get('from'));
    if(currentParams.get('to')) baseListUrl.searchParams.set('to', currentParams.get('to'));

    function openListWithHint(hint){
      const u = new URL(baseListUrl.toString());
      u.searchParams.set('hint', hint);
      window.open(u.toString(), '_blank');
    }

    function downloadChart(canvasId, fileBase){
      const c = charts[canvasId];
      if(!c) return;
      const a = document.createElement('a');
      a.href = c.toBase64Image();
      a.download = fileBase + '_' + new Date().toISOString().slice(0,10) + '.png';
      a.click();
    }

    const charts = {};

    charts['trendChart'] = new Chart(document.getElementById('trendChart'), {
      type: 'line',
      data: {
        labels: trendLabels,
        datasets: [{
          label: 'Applications',
          data: trendValues,
          tension: 0.35,
          fill: true,
          borderWidth: 2,
          pointRadius: 4,
          pointHoverRadius: 6
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display:false } },
        scales: {
          x: { grid: { display:false } },
          y: { beginAtZero:true, ticks:{ precision:0 } }
        },
        onClick: (evt, els) => {
          if(!els.length) return;
          const idx = els[0].index;
          const month = trendLabels[idx];
          openListWithHint('month:'+month);
        }
      }
    });

    charts['serviceChart'] = new Chart(document.getElementById('serviceChart'), {
      type: 'bar',
      data: {
        labels: serviceLabels,
        datasets: [{
          label: 'Count',
          data: serviceValues,
          borderWidth: 1,
          borderRadius: 8
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display:false } },
        scales: {
          x: { ticks:{ autoSkip:false }, grid:{ display:false } },
          y: { beginAtZero:true, ticks:{ precision:0 } }
        },
        onClick: (evt, els) => {
          if(!els.length) return;
          const idx = els[0].index;
          const svc = serviceLabels[idx];
          openListWithHint('service:'+svc);
        }
      }
    });

    charts['funnelChart'] = new Chart(document.getElementById('funnelChart'), {
      type: 'bar',
      data: {
        labels: funnelLabels,
        datasets: [{
          label: 'Count',
          data: funnelValues,
          borderRadius: 10,
          borderWidth: 1
        }]
      },
      options: {
        indexAxis:'y',
        responsive:true,
        plugins:{ legend:{ display:false }},
        scales:{
          x:{ beginAtZero:true, ticks:{ precision:0 }},
          y:{ grid:{ display:false }}
        },
        onClick:(evt,els)=>{
          if(!els.length) return;
          const idx = els[0].index;
          openListWithHint('service:'+funnelLabels[idx]);
        }
      }
    });

    charts['shiftChart'] = new Chart(document.getElementById('shiftChart'), {
      type: 'doughnut',
      data: {
        labels: shiftLabels,
        datasets: [{ data: shiftValues, borderWidth: 1 }]
      },
      options: {
        responsive:true,
        plugins:{ legend:{ position:'bottom' } },
        onClick:(evt,els)=>{
          if(!els.length) return;
          const idx = els[0].index;
          openListWithHint('shift:'+shiftLabels[idx]);
        }
      }
    });

    charts['siblingChart'] = new Chart(document.getElementById('siblingChart'), {
      type: 'pie',
      data: {
        labels: siblingLabels,
        datasets: [{ data: siblingValues, borderWidth: 1 }]
      },
      options: {
        responsive:true,
        plugins:{ legend:{ position:'bottom' } },
        onClick:(evt,els)=>{
          if(!els.length) return;
          const idx = els[0].index;
          openListWithHint('sibling:'+siblingLabels[idx]);
        }
      }
    });

    charts['ageChart'] = new Chart(document.getElementById('ageChart'), {
      type: 'bar',
      data: {
        labels: ageLabels,
        datasets: [{ data: ageValues, borderWidth: 1, borderRadius: 10 }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display:false } },
        scales: {
          x: { beginAtZero:true, ticks:{ precision:0 } },
          y: { grid:{ display:false } }
        },
        onClick:(evt,els)=>{
          if(!els.length) return;
          const idx = els[0].index;
          openListWithHint('age:'+ageLabels[idx]);
        }
      }
    });

    <?php if($hasGender): ?>
    charts['genderChart'] = new Chart(document.getElementById('genderChart'), {
      type: 'doughnut',
      data: {
        labels: genderLabels,
        datasets: [{ data: genderValues, borderWidth: 1 }]
      },
      options: {
        responsive:true,
        plugins:{ legend:{ position:'bottom' } },
        onClick:(evt,els)=>{
          if(!els.length) return;
          const idx = els[0].index;
          openListWithHint('gender:'+genderLabels[idx]);
        }
      }
    });

    // ===== Avg Age Unique Horizontal Bar =====
    (() => {
      const canvas = document.getElementById('avgAgeChart');
      if(!canvas) return;

      const ctx = canvas.getContext('2d');

      const gradMale = ctx.createLinearGradient(0,0,400,0);
      gradMale.addColorStop(0, 'rgba(59,130,246,0.18)');
      gradMale.addColorStop(1, 'rgba(59,130,246,1)');

      const gradFemale = ctx.createLinearGradient(0,0,400,0);
      gradFemale.addColorStop(0, 'rgba(236,72,153,0.18)');
      gradFemale.addColorStop(1, 'rgba(236,72,153,1)');

      charts['avgAgeChart'] = new Chart(canvas, {
        type: 'bar',
        data: {
          labels: avgAgeLabels,
          datasets: [{
            label: 'Average Age (years)',
            data: avgAgeValues,
            backgroundColor: [gradMale, gradFemale],
            borderRadius: 999,
            borderSkipped: false,
            barThickness: 22
          }]
        },
        options: {
          indexAxis: 'y',
          responsive: true,
          plugins: {
            legend: { display:false },
            tooltip: {
              callbacks: {
                label: (c) => ` ${c.raw} yrs`
              }
            }
          },
          scales: {
            x: {
              beginAtZero:true,
              ticks:{ precision:0 },
              grid:{ color:'rgba(15,23,42,0.06)' }
            },
            y: {
              grid:{ display:false },
              ticks:{ font:{ weight:'700' } }
            }
          }
        }
      });
    })();
    <?php endif; ?>
  </script>
</body>
</html>
