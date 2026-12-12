<?php
session_start();
require 'koneksi.php';

if (!empty($_SESSION['id_pengguna'])) {
    header('Location: home.php');
    exit;
}

$mode = ($_POST['mode'] ?? $_GET['mode'] ?? 'login') === 'register' ? 'register' : 'login';
$err = '';
$ok_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';

    if ($mode === 'register') {
        $nama = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
        $confirm = $_POST['confirm_password'] ?? '';

        if ($nama === '' || $email === '' || $pass === '') {
            $err = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $err = 'Please enter a valid email address.';
        } elseif (strlen($pass) < 8) {
            $err = 'Password must be at least 8 characters.';
        } elseif ($pass !== $confirm) {
            $err = 'Passwords do not match.';
        } else {
            $cek = mysqli_query($conn, "SELECT id_pengguna FROM pengguna WHERE email = '$email' LIMIT 1");
            if ($cek && mysqli_num_rows($cek) > 0) {
                $err = 'This email is already registered.';
            } else {
                $hash = mysqli_real_escape_string($conn, password_hash($pass, PASSWORD_DEFAULT));
                mysqli_query($conn, "INSERT INTO pengguna (nama, email, kata_sandi) VALUES ('$nama', '$email', '$hash')");
                $_SESSION['id_pengguna'] = (int) mysqli_insert_id($conn);
                header('Location: home.php');
                exit;
            }
        }
    } else {
        if ($email === '' || $pass === '') {
            $err = 'Please enter your email and password.';
        } else {
            $q = mysqli_query($conn, "SELECT id_pengguna, kata_sandi FROM pengguna WHERE email = '$email' LIMIT 1");
            if ($q && mysqli_num_rows($q) > 0) {
                $u = mysqli_fetch_assoc($q);
                $hash_db = $u['kata_sandi'] ?? '';
                // Mendukung password_hash maupun plain text awal di database
                if (password_verify($pass, $hash_db) || $pass === $hash_db) {
                    $_SESSION['id_pengguna'] = (int) $u['id_pengguna'];
                    header('Location: home.php');
                    exit;
                }
            }
            $err = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $mode === 'register' ? 'Create Account' : 'Log In' ?> · MARGIN : Between The Lines</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/page-card.css">
<style>
  body { display:flex; align-items:center; justify-content:center; min-height:100vh; padding:24px; }
  .auth-wrap { width:100%; max-width:460px; }
  .auth-card { padding:36px 32px; position:relative; overflow:hidden; }
  .auth-brand { text-align:center; margin-bottom:22px; }
  .auth-brand svg.bow { width:54px; height:40px; stroke:currentColor; fill:none; stroke-width:1.6; color:var(--rose-deep, #b86b77); }
  .auth-brand .logo { font-family:'Cinzel', serif; font-size:1.65rem; letter-spacing:.14em; font-weight:700; }
  .auth-brand .sub { display:block; font-family:'Cormorant Garamond', serif; font-size:.95rem; font-style:italic; letter-spacing:.06em; opacity:.8; }
  .auth-tabs { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:20px; background:rgba(0,0,0,.04); padding:5px; border-radius:999px; }
  .auth-tabs a { text-align:center; padding:8px 12px; border-radius:999px; text-decoration:none; font-size:.9rem; font-weight:700; color:inherit; opacity:.72; transition:.2s; }
  .auth-tabs a.active { background:#fff; opacity:1; box-shadow:0 2px 8px rgba(0,0,0,.06); }
  .field { margin-bottom:14px; }
  .field label { display:block; font-size:.86rem; font-weight:700; margin-bottom:6px; }
  .field input { width:100%; padding:10px 14px; border-radius:12px; border:1px solid rgba(92,64,68,.22); background:#fff; font:inherit; }
  .field input:focus { outline:none; border-color:var(--rose-deep, #b86b77); }
  .auth-err { background:#fdecea; color:#9e2a2b; padding:10px 14px; border-radius:12px; font-size:.88rem; margin-bottom:14px; }
  .auth-submit { width:100%; justify-content:center; margin-top:6px; padding:11px 18px; }
</style>
</head>
<body>
<div class="auth-wrap">
  <section class="add-card auth-card">
    <div class="auth-brand">
      <svg class="bow" viewBox="0 0 80 60"><path d="M40 30C30 10 8 4 6 16c-2 12 14 22 34 14zM40 30c10-20 32-26 34-14 2 12-14 22-34 14zM40 30c-4 8-10 18-14 26M40 30c4 8 10 18 14 26"/><circle cx="40" cy="30" r="5"/></svg>
      <div class="logo">MARGIN<span class="sub">Between The Lines</span></div>
    </div>

    <div class="auth-tabs">
      <a href="login.php?mode=login" class="<?= $mode === 'login' ? 'active' : '' ?>">Log In</a>
      <a href="login.php?mode=register" class="<?= $mode === 'register' ? 'active' : '' ?>">Create Account</a>
    </div>

    <?php if ($err): ?>
      <p class="auth-err" role="alert"><?= htmlspecialchars($err) ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php?mode=<?= $mode ?>" novalidate>
      <input type="hidden" name="mode" value="<?= $mode ?>">

      <?php if ($mode === 'register'): ?>
      <div class="field">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required maxlength="100" autocomplete="name">
      </div>
      <?php endif; ?>

      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autocomplete="email">
      </div>

      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="<?= $mode === 'register' ? 'new-password' : 'current-password' ?>">
      </div>

      <?php if ($mode === 'register'): ?>
      <div class="field">
        <label for="confirm_password">Confirm Password</label>
        <input id="confirm_password" name="confirm_password" type="password" required autocomplete="new-password">
      </div>
      <?php endif; ?>

      <button type="submit" class="btn auth-submit">
        <?= $mode === 'register' ? 'Create Account' : 'Log In' ?>
      </button>
    </form>
  </section>
</div>
</body>
</html>