<?php
require_once __DIR__ . '/auth.php';

$err = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();

  $email = trim($_POST['email'] ?? '');
  $pass  = trim($_POST['password'] ?? '');

  if ($email === '' || $pass === '') {
    $err = "Please enter email and password.";
  } else {

    // NOTE: your users table column is `password` (not password_hash)
    $stmt = $mysqli->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    if ($stmt) {
      $stmt->bind_param('s', $email);
      $stmt->execute();
      $res  = $stmt->get_result();
      $user = $res ? $res->fetch_assoc() : null;
      $stmt->close();

      if ($user) {
        if ((int)($user['is_active'] ?? 0) !== 1) {
          $err = "Your account is inactive. Please contact Super Admin.";
        } elseif (password_verify($pass, $user['password'])) {
          auth_login($user);

          // slug-based redirect
          $next = $_GET['next'] ?? 'dashboard';
          header("Location: {$next}");
          exit;
        } else {
          $err = "Invalid credentials.";
        }
      } else {
        $err = "Invalid credentials.";
      }
    } else {
      $err = "Login system error.";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nurture Nest – EIP Admin Login</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet"/>
  <!-- Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --nn-primary: rgb(241,114,82);
      --nn-primary-alt: rgb(60,143,73);
      --nn-deep: #0f172a;
      --nn-muted: #6b7280;
      --nn-glass: rgba(255,255,255,0.8);
      --nn-glass-strong: rgba(255,255,255,0.94);
      --nn-border: rgba(15, 23, 42, 0.10);
      --nn-shadow: 0 24px 70px rgba(16,24,48,0.22);
    }

    *{ box-sizing:border-box; }
    body{
      font-family: "Poppins", system-ui, -apple-system, "Segoe UI", sans-serif;
      min-height:100vh;
      color:#0b1020;

      background:
        radial-gradient(1100px 520px at -10% -10%, rgba(241,114,82,0.18), transparent 55%),
        radial-gradient(1000px 520px at 110% 10%, rgba(60,143,73,0.18), transparent 55%),
        radial-gradient(900px 520px at 40% 110%, rgba(255, 91, 154, 0.10), transparent 55%),
        linear-gradient(180deg, #f8fafc 0%, #f5f7ff 55%, #ffffff 100%);
      overflow-x:hidden;
    }

    .blob{
      position:fixed;
      width:420px; height:420px;
      border-radius:50%;
      filter: blur(60px);
      opacity:.55;
      z-index:-1;
      animation: floaty 10s ease-in-out infinite;
    }
    .blob.b1{ background:rgba(241,114,82,.35); top:-120px; left:-120px; }
    .blob.b2{ background:rgba(60,143,73,.35); top:-80px; right:-140px; animation-delay:1.2s; }
    .blob.b3{ background:rgba(255, 91, 154,.25); bottom:-140px; left:18%; animation-delay:2.4s; }

    @keyframes floaty{
      0%,100% { transform: translateY(0) translateX(0) scale(1); }
      50% { transform: translateY(20px) translateX(10px) scale(1.05); }
    }

    .login-shell{
      min-height:100vh;
      display:grid;
      place-items:center;
      padding:1.2rem;
    }

    .login-card{
      width: min(980px, 100%);
      border-radius:24px;
      background: var(--nn-glass);
      border:1px solid var(--nn-border);
      box-shadow: var(--nn-shadow);
      backdrop-filter: blur(14px);
      overflow:hidden;
      display:grid;
      grid-template-columns: 1.05fr 0.95fr;
      transform: translateY(14px) scale(.98);
      opacity:0;
      animation: popIn .6s ease-out forwards;
    }

    @keyframes popIn{
      to { transform: translateY(0) scale(1); opacity:1; }
    }

    @media (max-width: 991.98px){
      .login-card{ grid-template-columns: 1fr; }
    }

    .login-hero{
      padding:2.2rem 2rem;
      background:
        radial-gradient(700px 300px at 0% 0%, rgba(241,114,82,0.18), transparent 60%),
        radial-gradient(700px 320px at 100% 0%, rgba(60,143,73,0.16), transparent 60%),
        linear-gradient(135deg, rgba(255,255,255,0.85), rgba(255,255,255,0.95));
      border-right:1px dashed rgba(15,23,42,0.08);
      display:flex;
      flex-direction:column;
      justify-content:center;
      gap:1rem;
    }
    .brand{
      display:flex; align-items:center; gap:.9rem;
    }
    .brand img{
      height:64px; width:auto;
      filter: drop-shadow(0 6px 14px rgba(0,0,0,0.14));
    }
    .brand h1{
      font-size:1.5rem; margin:0; font-weight:700; color:var(--nn-deep);
      line-height:1.1;
    }
    .brand small{
      display:block; font-size:.82rem; color:var(--nn-muted); font-weight:600; letter-spacing:.02em;
      margin-top:.2rem;
    }

    .hero-title{
      font-size:1.6rem; font-weight:700; color:var(--nn-deep); margin-bottom:.2rem;
    }
    .hero-title .accent{ color:var(--nn-primary); }
    .hero-sub{
      font-size:.95rem; color:#4b5563; line-height:1.6;
    }

    .feature-pills{
      display:flex; flex-wrap:wrap; gap:.5rem; margin-top:.2rem;
    }
    .pill{
      font-size:.78rem; font-weight:600;
      padding:.35rem .75rem; border-radius:999px;
      background: rgba(241,114,82,0.10);
      color:#111827;
      display:inline-flex; align-items:center; gap:.35rem;
    }
    .pill i{ color:var(--nn-primary); }

    .login-illustration{
      margin-top:1rem;
      background: #fff;
      border-radius:18px;
      padding:1.1rem;
      border:1px solid rgba(15,23,42,0.08);
      display:grid; grid-template-columns:repeat(3,1fr); gap:.6rem;
    }
    .mini-card{
      border-radius:14px; padding:.9rem .8rem;
      background:linear-gradient(135deg, rgba(241,114,82,.08), rgba(60,143,73,.08));
      border:1px dashed rgba(15,23,42,.08);
      text-align:center;
    }
    .mini-card .num{ font-size:1.2rem; font-weight:800; color:var(--nn-deep); }
    .mini-card .lbl{ font-size:.75rem; color:var(--nn-muted); font-weight:600; }

    .login-form{
      padding:2.2rem 2rem;
      background: var(--nn-glass-strong);
      display:flex; flex-direction:column; justify-content:center;
    }

    .form-title{
      font-size:1.25rem; font-weight:700; margin-bottom:.2rem; color:var(--nn-deep);
    }
    .form-sub{
      font-size:.88rem; color:var(--nn-muted); margin-bottom:1.2rem;
    }

    .floating{
      position:relative;
      margin-bottom:1rem;
    }
    .floating input{
      width:100%;
      border-radius:14px;
      border:1px solid rgba(15,23,42,0.10);
      background:#fff;
      padding:1rem 2.8rem 1rem 2.6rem;
      font-size:.95rem;
      outline:none;
      transition:.15s ease;
    }
    .floating input:focus{
      border-color: var(--nn-primary);
      box-shadow:0 0 0 .18rem rgba(241,114,82,.18);
    }
    .floating label{
      position:absolute;
      left:2.55rem; top:50%;
      transform:translateY(-50%);
      font-size:.9rem; color:var(--nn-muted);
      pointer-events:none; transition:.15s ease;
      background:#fff; padding:0 .3rem;
    }
    .floating input:not(:placeholder-shown) + label,
    .floating input:focus + label{
      top:-.48rem; font-size:.75rem; font-weight:600; color:var(--nn-primary);
    }
    .floating .icon{
      position:absolute; left:.9rem; top:50%; transform:translateY(-50%);
      color:#9aa0ad; font-size:1rem;
    }

    .toggle-pass{
      position:absolute; right:.8rem; top:50%; transform:translateY(-50%);
      border:none; background:transparent; color:#8b91a1; font-size:1rem;
      padding:.25rem .4rem; border-radius:8px;
    }
    .toggle-pass:hover{ color:var(--nn-deep); background:#f3f4f6; }

    .caps-hint{
      display:none; font-size:.75rem; color:#b45309; margin-top:.3rem;
    }

    .login-actions{
      display:flex; justify-content:space-between; align-items:center; gap:.8rem;
      margin:.4rem 0 1rem;
      font-size:.85rem;
    }

    .btn-login{
      width:100%;
      border:none;
      border-radius:999px;
      padding:.85rem 1rem;
      font-weight:700; font-size:.95rem;
      color:#fff;
      background: linear-gradient(135deg, var(--nn-primary), var(--nn-primary-alt));
      box-shadow:0 14px 30px rgba(241,114,82,.35);
      transition:.15s ease;
      position:relative;
      overflow:hidden;
    }
    .btn-login:hover{
      filter:brightness(1.04);
      transform:translateY(-1px);
      box-shadow:0 18px 40px rgba(241,114,82,.42);
    }
    .btn-login .spinner{
      width:18px; height:18px; border:2px solid rgba(255,255,255,.6); border-top-color:#fff;
      border-radius:50%; display:none; animation:spin 1s linear infinite;
      position:absolute; right:16px; top:50%; transform:translateY(-50%);
    }
    @keyframes spin{ to{ transform:translateY(-50%) rotate(360deg); } }

    .error-banner{
      border-radius:14px;
      padding:.8rem .9rem;
      font-size:.9rem;
      background: rgba(231,76,60,0.12);
      color:#b42318;
      border:1px solid rgba(231,76,60,0.25);
      display:flex; gap:.6rem; align-items:flex-start;
      margin-bottom:1rem;
      animation: shake .3s ease;
    }
    @keyframes shake{
      0%{ transform: translateX(0); }
      25%{ transform: translateX(-4px); }
      50%{ transform: translateX(4px); }
      75%{ transform: translateX(-3px); }
      100%{ transform: translateX(0); }
    }

    .foot{
      text-align:center; font-size:.78rem; color:var(--nn-muted); margin-top:1rem;
    }
    .foot .dot{ display:inline-block; width:6px; height:6px; border-radius:50%; background:var(--nn-primary); margin:0 .35rem; }
  </style>
</head>
<body>

<div class="blob b1"></div>
<div class="blob b2"></div>
<div class="blob b3"></div>

<div class="login-shell">
  <div class="login-card">

    <section class="login-hero">
      <div class="brand">
        <img src="images/ATI_NN.png" alt="Nurture Nest">
        <div>
          <h1>Nurture Nest</h1>
          <small>EIP Admin Panel</small>
        </div>
      </div>

      <div>
        <div class="hero-title">Welcome back, <span class="accent">Admin</span> 👋</div>
        <div class="hero-sub">
          Manage EIP applications, review admissions, export data and monitor service trends —
          all in one place.
        </div>
      </div>

      <div class="feature-pills">
        <span class="pill"><i class="fa-solid fa-shield-heart"></i> Secure Access</span>
        <span class="pill"><i class="fa-solid fa-chart-line"></i> Live Dashboard</span>
        <span class="pill"><i class="fa-solid fa-file-export"></i> Filtered Exports</span>
      </div>

      <div class="login-illustration">
        <div class="mini-card">
          <div class="num">EIP</div>
          <div class="lbl">Admissions</div>
        </div>
        <div class="mini-card">
          <div class="num">KPI</div>
          <div class="lbl">Insights</div>
        </div>
        <div class="mini-card">
          <div class="num">CSV</div>
          <div class="lbl">Exports</div>
        </div>
      </div>
    </section>

    <section class="login-form">
      <div class="form-title">Sign in to continue</div>
      <div class="form-sub">Use your authorized admin credentials.</div>

      <?php if ($err): ?>
        <div class="error-banner">
          <i class="fa-solid fa-triangle-exclamation mt-1"></i>
          <div><?= h($err) ?></div>
        </div>
      <?php endif; ?>

      <form method="post" id="loginForm" autocomplete="on">
        <?= csrf_field(); ?>

        <div class="floating">
          <i class="fa-regular fa-envelope icon"></i>
          <input
            type="email"
            name="email"
            id="email"
            placeholder=" "
            required
            value="<?= h($email) ?>"
            autofocus
          />
          <label for="email">Email address</label>
        </div>

        <div class="floating">
          <i class="fa-solid fa-lock icon"></i>
          <input
            type="password"
            name="password"
            id="password"
            placeholder=" "
            required
          />
          <label for="password">Password</label>

          <button class="toggle-pass" type="button" id="togglePass" aria-label="Toggle password">
            <i class="fa-regular fa-eye"></i>
          </button>
          <div class="caps-hint" id="capsHint">
            <i class="fa-solid fa-arrow-up-long me-1"></i>Caps Lock is ON
          </div>
        </div>

        <div class="login-actions">
          <label class="form-check-label d-flex align-items-center gap-2">
            <input class="form-check-input mt-0" type="checkbox" name="remember" value="1">
            Remember me
          </label>
          <a href="#" class="text-decoration-none" style="color:var(--nn-primary); font-weight:600; font-size:.85rem"
             onclick="alert('Ask Super Admin to reset your password.'); return false;">
            Forgot password?
          </a>
        </div>

        <button class="btn-login" id="loginBtn" type="submit">
          <span>Login</span>
          <span class="spinner" id="btnSpinner"></span>
        </button>
      </form>

      <div class="foot">
        Nurture Nest EIP <span class="dot"></span> BPCL
      </div>
    </section>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const togglePass = document.getElementById('togglePass');
  const passInput  = document.getElementById('password');
  togglePass.addEventListener('click', () => {
    const isPwd = passInput.type === 'password';
    passInput.type = isPwd ? 'text' : 'password';
    togglePass.innerHTML = isPwd
      ? '<i class="fa-regular fa-eye-slash"></i>'
      : '<i class="fa-regular fa-eye"></i>';
    passInput.focus();
  });

  const capsHint = document.getElementById('capsHint');
  passInput.addEventListener('keyup', (e) => {
    capsHint.style.display = (e.getModifierState && e.getModifierState('CapsLock')) ? 'block' : 'none';
  });

  const form = document.getElementById('loginForm');
  const btn  = document.getElementById('loginBtn');
  const spn  = document.getElementById('btnSpinner');
  form.addEventListener('submit', () => {
    btn.setAttribute('disabled', 'disabled');
    spn.style.display = 'inline-block';
  });
</script>
</body>
</html>
