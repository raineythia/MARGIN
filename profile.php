<?php
require 'koneksi.php';
require 'auth.php';

// 1. Ambil data akun pengguna
$q_user = mysqli_query($conn, "SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = $id_pengguna LIMIT 1");
$user = ($q_user && mysqli_num_rows($q_user) > 0) ? mysqli_fetch_assoc($q_user) : ['nama' => 'Suha', 'email' => 'suha@example.com'];
$inisial = strtoupper(mb_substr($user['nama'], 0, 1));

// Cek file foto profil berdasarkan id_pengguna
$avatar_files = glob(__DIR__ . '/img/pfp/user_' . $id_pengguna . '.*');
$avatar_url = !empty($avatar_files) ? 'img/pfp/' . basename($avatar_files[0]) . '?t=' . filemtime($avatar_files[0]) : '';

// 2. Ambil kutipan milik pengguna untuk bagian penutup di bawah
$q_kutipan = mysqli_query($conn, "SELECT k.teks_kutipan, k.nomor_halaman, b.judul
                                  FROM kutipan k
                                  JOIN koleksi_rak kr ON k.id_koleksi = kr.id_koleksi
                                  JOIN buku b ON kr.id_buku = b.id_buku
                                  WHERE kr.id_pengguna = $id_pengguna
                                  ORDER BY k.id_kutipan DESC");
$db_quotes = [];
if($q_kutipan){
    while($qt = mysqli_fetch_assoc($q_kutipan)){
        $db_quotes[] = [
            't' => '“' . $qt['teks_kutipan'] . '”',
            's' => $qt['judul'] . ($qt['nomor_halaman'] ? ' · p. ' . $qt['nomor_halaman'] : '')
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profile · MARGIN : Between The Lines</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/page-card.css">
<link rel="stylesheet" href="css/profile.css">
</head>
<body>

<!-- Ikon dipakai ulang lewat <symbol> -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-home" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10"/></symbol>
  <symbol id="i-book" viewBox="0 0 24 24"><path d="M12 6c-2-1.5-5-2-9-2v14c4 0 7 .5 9 2 2-1.5 5-2 9-2V4c-4 0-7 .5-9 2zM12 6v14"/></symbol>
  <symbol id="i-feather" viewBox="0 0 24 24"><path d="M20 4c-8 0-13 5-13 12l-3 4M20 4c0 6-4 11-11 11M14 10H9"/></symbol>
  <symbol id="i-chart" viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-5-5"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h10"/></symbol>
  <symbol id="i-shuffle" viewBox="0 0 24 24"><path d="M3 7h4c5 0 5 10 10 10h4M3 17h4c1.5 0 2.5-.8 3.3-2M14 8.5C14.8 7.6 15.8 7 17 7h4M18 4l3 3-3 3M18 14l3 3-3 3"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
  <symbol id="i-page" viewBox="0 0 24 24"><path d="M6 3h8l5 5v13H6zM14 3v5h5M9 13h7M9 17h5"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
  <symbol id="i-spark" viewBox="0 0 24 24"><path d="M12 2c.6 5.5 4.5 9.4 10 10-5.5.6-9.4 4.5-10 10-.6-5.5-4.5-9.4-10-10 5.5-.6 9.4-4.5 10-10z"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="i-camera" viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v12H4zM12 17a4 4 0 100-8 4 4 0 000 8z"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><path d="M3 6h18v12H3zM3 7l9 7 9-7"/></symbol>
  <symbol id="i-lock" viewBox="0 0 24 24"><path d="M6 11h12v9H6zM8 11V8a4 4 0 018 0v3"/></symbol>
  <symbol id="i-pencil" viewBox="0 0 24 24"><path d="M4 20l1-4L16 5l3 3L8 19zM14 7l3 3"/></symbol>
  <symbol id="i-save" viewBox="0 0 24 24"><path d="M5 4h11l3 3v13H5zM8 4v5h7V4M8 20v-6h8v6"/></symbol>
  <symbol id="i-logout" viewBox="0 0 24 24"><path d="M10 4H5v16h5M15 8l4 4-4 4M19 12H9"/></symbol>
  <symbol id="i-bow" viewBox="0 0 80 60"><path d="M40 30C30 10 8 4 6 16c-2 12 14 22 34 14zM40 30c10-20 32-26 34-14 2 12-14 22-34 14zM40 30c-4 8-10 18-14 26M40 30c4 8 10 18 14 26"/><circle cx="40" cy="30" r="5"/></symbol>
  <symbol id="i-branch" viewBox="0 0 120 120"><path d="M10 115C30 80 55 50 100 8M40 80c-14-2-22-12-20-26 14 2 22 12 20 26zM62 55c-12-4-16-16-12-28 12 4 16 16 12 28zM82 30c-8-6-9-17-3-26 8 6 9 17 3 26z"/></symbol>
</svg>

<aside class="sidebar" id="sidebar" aria-label="Main menu">
  <div class="brand">
    <svg class="bow" viewBox="0 0 80 60"><use href="#i-bow"/></svg>
    <div class="logo">MARGIN<span class="sub">Between The Lines</span></div>
    <hr>
    <div class="tag">Read · Reflect · Remember</div>
  </div>
  <nav class="nav">
    <a href="home.php" title="Home"><svg><use href="#i-home"/></svg><span>Home</span></a>
    <a href="bookshelf.php" title="My Bookshelf"><svg><use href="#i-book"/></svg><span>My Bookshelf</span></a>
    <a href="journal.php" title="Between The Lines Journal"><svg><use href="#i-feather"/></svg><span>Between The Lines Journal</span></a>
    <a href="recap.php" title="Stats &amp; Recap"><svg><use href="#i-chart"/></svg><span>Stats &amp; Recap</span></a>
    <a href="profile.php" class="active" title="Profile" aria-current="page"><svg><use href="#i-user"/></svg><span>Profile</span></a>
  </nav>
  <div class="side-art"><svg viewBox="0 0 120 120"><use href="#i-branch"/></svg></div>
</aside>


<div class="main">
  <header class="topbar">
    <button class="toggle" id="toggle" aria-label="Toggle menu" aria-expanded="true"><svg><use href="#i-menu"/></svg></button>
  </header>

  <section class="add-card" aria-labelledby="t-profile">
    <svg class="deco branch" viewBox="0 0 120 120" aria-hidden="true"><use href="#i-branch"/></svg>
    <svg class="deco bow" viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg>

    <div class="add-head">
      <h1 id="t-profile"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Profile</h1>
      <p>A little corner for you.</p>
      <div class="divider"><svg viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg></div>
    </div>

    <div class="profile-grid" id="profileGrid">
      <!-- Foto profil: murni upload dari pengguna -->
      <div class="avatar-wrap">
          <div class="photo" id="photo">
            <span id="initial" <?= $avatar_url ? 'hidden' : '' ?>><?= htmlspecialchars($inisial) ?></span>
            <img id="photoImg" src="<?= htmlspecialchars($avatar_url) ?>" alt="Your profile picture" <?= $avatar_url ? '' : 'hidden' ?>>
          </div>
          <button type="button" class="edit edit-only" id="editPhoto" aria-label="Change profile picture"><svg><use href="#i-pencil"/></svg></button>
        </div>
        <h2 id="shownName"><?= htmlspecialchars($user['nama']) ?></h2>
        <p class="mail" id="shownEmail"><?= htmlspecialchars($user['email']) ?></p>
        <div class="divider small"><svg viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg></div>
        <button type="button" class="btn soft edit-only" id="changePhoto"><svg><use href="#i-camera"/></svg>Change Profile Picture</button>
        <button type="button" class="link edit-only" id="removePhoto" <?= $avatar_url ? '' : 'hidden' ?>>Remove photo</button>
        <p class="err photo-err" id="photoErr" role="alert"></p>
        <input type="file" id="photoFile" accept="image/*" hidden>
      </aside>

      <div class="account">
        <!-- MODE LIHAT (tampilan awal) -->
        <div id="viewPanel">
          <h2 class="sec"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Account Information</h2>
          <dl class="info">
            <div class="info-row"><dt><svg><use href="#i-user"/></svg>Name</dt><dd id="vName"><?= htmlspecialchars($user['nama']) ?></dd></div>
            <div class="info-row"><dt><svg><use href="#i-mail"/></svg>Email</dt><dd id="vEmail"><?= htmlspecialchars($user['email']) ?></dd></div>
            <div class="info-row"><dt><svg><use href="#i-lock"/></svg>Password</dt><dd>••••••••</dd></div>
          </dl>
          <div class="actions">
            <a href="logout.php" class="btn outline"><svg><use href="#i-logout"/></svg>Log Out</a>
            <button type="button" class="btn" id="editBtn"><svg><use href="#i-pencil"/></svg>Edit Profile</button>
          </div>
          <p class="status" id="status" role="status" aria-live="polite"></p>
        </div>

        <!-- MODE EDIT (muncul setelah tombol Edit Profile ditekan) -->
        <form id="profileForm" hidden novalidate>
          <h2 class="sec"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Edit Profile</h2>
          <div class="field">
          <label for="name"><svg><use href="#i-user"/></svg>Name <b class="req">*</b></label>
          <input id="name" name="name" type="text" value="<?= htmlspecialchars($user['nama']) ?>" required maxlength="100" autocomplete="name">
          <p class="err"></p>
        </div>

        <div class="field">
          <label for="email"><svg><use href="#i-mail"/></svg>Email <b class="req">*</b></label>
          <input id="email" name="email" type="email" value="<?= htmlspecialchars($user['email']) ?>" required data-msg="Enter a valid email address." autocomplete="email">
          <p class="err"></p>
        </div>

        <div class="field">
          <label for="pwShown"><svg><use href="#i-lock"/></svg>Password</label>
          <div class="pw-row">
            <input id="pwShown" type="password" value="••••••••" readonly tabindex="-1" aria-label="Password hidden">
            <button type="button" class="link" id="pwToggle" aria-expanded="false" aria-controls="pwPanel"><span id="pwLabel">Change Password</span><svg><use href="#i-arrow"/></svg></button>
          </div>
        </div>

        <div class="pw-panel" id="pwPanel" hidden>
          <div class="field">
            <label for="pwCurrent">Current Password <b class="req">*</b></label>
            <input id="pwCurrent" name="current_password" type="password" required disabled autocomplete="current-password">
            <p class="err"></p>
          </div>
          <div class="field">
            <label for="pwNew">New Password <b class="req">*</b></label>
            <input id="pwNew" name="new_password" type="password" required minlength="8" data-msg="Use at least 8 characters." disabled autocomplete="new-password">
            <p class="err"></p>
          </div>
          <div class="field">
            <label for="pwConfirm">Confirm New Password <b class="req">*</b></label>
            <input id="pwConfirm" name="confirm_password" type="password" required data-msg="Passwords do not match." disabled autocomplete="new-password">
            <p class="err"></p>
          </div>
        </div>
          <div class="actions">
            <button type="button" class="btn outline" id="cancelEdit">Cancel</button>
            <button type="submit" class="btn"><svg><use href="#i-save"/></svg>Save Changes</button>
          </div>
        </form>
      </div>
    </div>

    <figure class="closing" id="closing" aria-label="A quote from your collection">
      <blockquote id="pQuote">“Books are a uniquely portable magic.”</blockquote>
      <figcaption id="pSrc">On Writing · Stephen King</figcaption>
    </figure>
  </section>
</div>

<script>
window.DB_HOME_QUOTES = <?= json_encode($db_quotes, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="js/sidebar.js"></script>
<script src="js/quotes.js"></script>
<script src="js/profile.js?v=3"></script>
</body>
</html>