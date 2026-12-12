<?php
require 'koneksi.php';
require 'auth.php';

$sql_rak = "SELECT kr.id_koleksi, kr.status_baca, kr.halaman_terakhir, kr.tanggal_mulai, b.id_buku, b.judul, b.isbn, b.jumlah_halaman, b.tahun_terbit, b.sampul, p.nama_penerbit,
GROUP_CONCAT(pn.nama_penulis SEPARATOR ', ') AS penulis
            FROM koleksi_rak kr
            JOIN buku b ON kr.id_buku = b.id_buku
            LEFT JOIN penerbit p ON b.id_penerbit = p.id_penerbit
            LEFT JOIN ditulis_oleh d ON b.id_buku = d.id_buku
            LEFT JOIN penulis pn ON d.id_penulis = pn.id_penulis
            WHERE kr.id_pengguna = $id_pengguna
            GROUP BY kr.id_koleksi
            ORDER BY kr.id_koleksi DESC";
$res_rak = mysqli_query($conn, $sql_rak);
$daftar_buku = [];
$status_map = ['Want to Read' => 'want', 'Currently Reading' => 'reading', 'Completed' => 'completed', 'On Hold' => 'hold'];

while($row = mysqli_fetch_assoc($res_rak)){
    $daftar_buku[] = [
        'id'        => (int) $row['id_buku'],
        'title'     => $row['judul'],
        'author'    => $row['penulis'] ?? 'Unknown Author',
        'publisher' => $row['nama_penerbit'] ?? '',
        'year'      => (int) $row['tahun_terbit'],
        'isbn'      => $row['isbn'] ?? '',
        'pages'     => (int) $row['jumlah_halaman'],
        'status'    => $status_map[$row['status_baca']] ?? 'want',
        'last'      => (int) $row['halaman_terakhir'],
        'started'   => $row['tanggal_mulai'],
        'cover'     => !empty($row['sampul']) ? $row['sampul'] : null
    ];
}

$sql_sesi = "SELECT sb.id_sesi, kr.id_buku, sb.tanggal_sesi, sb.halaman_awal, sb.halaman_akhir, sb.durasi
             FROM sesi_baca sb
             JOIN koleksi_rak kr ON sb.id_koleksi = kr.id_koleksi
             WHERE kr.id_pengguna = $id_pengguna
             ORDER BY sb.tanggal_sesi DESC, sb.id_sesi DESC";
$res_sesi = mysqli_query($conn, $sql_sesi);
$daftar_sesi = [];
if($res_sesi){
    while($s = mysqli_fetch_assoc($res_sesi)){
        $daftar_sesi[] = [
            'id'      => (int) $s['id_sesi'],
            'bookId'  => (int) $s['id_buku'],
            'date'    => $s['tanggal_sesi'],
            'start'   => (int) $s['halaman_awal'],
            'end'     => (int) $s['halaman_akhir'],
            'minutes' => (int) $s['durasi_menit'],
            'mood'    => null
        ];
    }
}

$sql_kutipan = "SELECT k.id_kutipan, kr.id_buku, k.teks_kutipan, k.nomor_halaman
                FROM kutipan k
                JOIN koleksi_rak kr ON k.id_koleksi = kr.id_koleksi
                WHERE kr.id_pengguna = $id_pengguna
                ORDER BY k.id_kutipan DESC";
$res_kutipan = mysqli_query($conn, $sql_kutipan);
$daftar_kutipan = [];
if($res_kutipan){
    while($q = mysqli_fetch_assoc($res_kutipan)){
        $daftar_kutipan[] = [
            'id'     => (int) $q['id_kutipan'],
            'bookId' => (int) $q['id_buku'],
            'text'   => $q['teks_kutipan'],
            'page'   => $q['nomor_halaman'] ? (int) $q['nomor_halaman'] : null
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Book · MARGIN : Between The Lines</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/page-card.css">
<link rel="stylesheet" href="css/book.css">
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
  <symbol id="i-back" viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></symbol>
  <symbol id="i-pencil" viewBox="0 0 24 24"><path d="M4 20l1-4L16 5l3 3L8 19zM14 7l3 3"/></symbol>
  <symbol id="i-calendar" viewBox="0 0 24 24"><path d="M4 6h16v14H4zM4 10h16M8 3v4M16 3v4"/></symbol>
  <symbol id="i-building" viewBox="0 0 24 24"><path d="M5 21V5l7-2 7 2v16M9 9h2M13 9h2M9 13h2M13 13h2M10 21v-4h4v4"/></symbol>
  <symbol id="i-stopwatch" viewBox="0 0 24 24"><circle cx="12" cy="13" r="7"/><path d="M12 13V9M9 3h6M12 3v3"/></symbol>
  <symbol id="i-hourglass" viewBox="0 0 24 24"><path d="M6 3h12M6 21h12M7 3c0 5 5 6 5 9s-5 4-5 9M17 3c0 5-5 6-5 9s5 4 5 9"/></symbol>
  <symbol id="i-play" viewBox="0 0 24 24"><path d="M8 5l11 7-11 7z"/></symbol>
  <symbol id="i-pause" viewBox="0 0 24 24"><path d="M8 5v14M16 5v14"/></symbol>
  <symbol id="i-stop" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="2"/></symbol>
  <symbol id="i-heartbook" viewBox="0 0 24 24"><path d="M6 3h12v18H6zM6 17h12M12 14s-3-1.800-3-3.800A1.700 1.700 0 0112 9.300a1.700 1.700 0 013 .9c0 2-3 3.800-3 3.800z"/></symbol>
  <symbol id="i-happy" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9 10h.01M15 10h.01"/><path d="M8.5 14c1 1.8 2.100 2.600 3.500 2.600s2.500-.8 3.500-2.600"/></symbol>
  <symbol id="i-sad" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9 10h.01M15 10h.01"/><path d="M8.500 16.500c1-1.800 2.100-2.600 3.500-2.600s2.500.8 3.500 2.600"/></symbol>
  <symbol id="i-lovely" viewBox="0 0 24 24"><path d="M12 20s-7-4.200-7-9.200C5 8 7 6.500 9 6.500c1.300 0 2.400.6 3 1.700.6-1.100 1.700-1.700 3-1.700 2 0 4 1.500 4 4.300 0 5-7 9.200-7 9.200z"/></symbol>
  <symbol id="i-flat" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9 10h.01M15 10h.01"/><path d="M9 15.500h6"/></symbol>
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
    <a href="bookshelf.php" class="active" title="My Bookshelf" aria-current="page"><svg><use href="#i-book"/></svg><span>My Bookshelf</span></a>
    <a href="journal.php" title="Between The Lines Journal"><svg><use href="#i-feather"/></svg><span>Between The Lines Journal</span></a>
    <a href="recap.php" title="Stats &amp; Recap"><svg><use href="#i-chart"/></svg><span>Stats &amp; Recap</span></a>
    <a href="profile.php" title="Profile"><svg><use href="#i-user"/></svg><span>Profile</span></a>
  </nav>
  <div class="side-art"><svg viewBox="0 0 120 120"><use href="#i-branch"/></svg></div>
</aside>


<div class="main">
  <header class="topbar">
    <button class="toggle" id="toggle" aria-label="Toggle menu" aria-expanded="true"><svg><use href="#i-menu"/></svg></button>
  </header>

  <section class="add-card" aria-label="Book details">
    <svg class="deco branch" viewBox="0 0 120 120" aria-hidden="true"><use href="#i-branch"/></svg>
    <svg class="deco bow" viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg>

    <a href="bookshelf.php" class="back"><svg><use href="#i-back"/></svg>Back</a>

    <div class="nf" id="notFound" hidden>
      <p>We couldn't find that book on your shelf.</p>
      <a href="bookshelf.php" class="btn soft">Back to My Bookshelf</a>
    </div>

    <div id="bookView">
      <div class="bk-top">
        <div class="bk-cover" id="bkCover"></div>

        <div class="bk-info">
          <h1 id="t-book"></h1>
          <p class="bk-author" id="bkAuthor"></p>
          <ul class="bk-meta">
            <li><svg><use href="#i-book"/></svg><span><b id="mPages"></b> pages</span></li>
            <li><svg><use href="#i-calendar"/></svg><span id="mYear"></span></li>
            <li><svg><use href="#i-building"/></svg><span id="mPub"></span></li>
          </ul>
          <div class="bk-status">
            <label for="statusSel" class="sr">Reading status</label>
            <select id="statusSel">
              <option value="want">Want to Read</option>
              <option value="reading">Currently Reading</option>
              <option value="completed">Completed</option>
              <option value="hold">On Hold</option>
            </select>
            <div class="pbar">
              <div class="progress" id="topBar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-label="Reading progress"><i id="topFill"></i></div>
              <span id="topPct"></span>
            </div>
            <p class="last" id="lastRead"></p>
          </div>
        </div>

        <section class="bpanel" aria-labelledby="t-quotes">
          <div class="phead">
            <h2 id="t-quotes"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Your Quotes</h2>
            <button type="button" class="btn soft mini" id="addQuoteBtn"><svg><use href="#i-plus"/></svg>Add Quote</button>
          </div>
          <ul class="q-list" id="qList"></ul>
          <a class="more" id="reflectLink" href="journal.php">Write a reflection <svg><use href="#i-arrow"/></svg></a>
        </section>
      </div>

      <p class="toast" id="toast" role="status" aria-live="polite"></p>

      <div class="bk-mid">
        <section class="bpanel" aria-labelledby="t-sess">
          <div class="phead">
            <h2 id="t-sess"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Reading Session</h2>
            <button type="button" class="more" id="historyBtn">View History <svg><use href="#i-arrow"/></svg></button>
          </div>
          <div class="srow"><svg><use href="#i-clock"/></svg><div><small>Last Session</small><b id="lastSess">–</b><small id="lastPages"></small></div></div>
          <div class="srow"><svg><use href="#i-chart"/></svg><div><small>Total Reading Time</small><b id="totalTime">–</b><small id="totalCount"></small></div></div>
        </section>

        <section class="bpanel" aria-labelledby="t-cont">
          <div class="phead"><h2 id="t-cont"><svg><use href="#i-play"/></svg>Continue Reading</h2></div>
          <div class="opts">
            <div class="opt">
              <svg class="big"><use href="#i-stopwatch"/></svg>
              <h3>Read Until You're Done</h3>
              <p>We'll track your reading until you stop.</p>
              <button type="button" class="btn soft" id="startFree">Start Reading</button>
            </div>
            <div class="opt">
              <svg class="big"><use href="#i-hourglass"/></svg>
              <h3>Read for a While</h3>
              <p>Set a timer for your session.</p>
              <label for="mins" class="sr">Timer length</label>
              <select id="mins">
                <option value="15">15 minutes</option>
                <option value="30" selected>30 minutes</option>
                <option value="45">45 minutes</option>
                <option value="60">60 minutes</option>
                <option value="90">90 minutes</option>
              </select>
              <button type="button" class="btn soft" id="startTimer">Start Timer</button>
            </div>
          </div>
          <p class="cnote" id="doneNote" hidden>You've finished this book. Change its status to start reading it again.</p>
        </section>

        <section class="bpanel" aria-labelledby="t-prog">
          <div class="phead"><h2 id="t-prog"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Reading Progress</h2></div>
          <div class="pgrid">
            <div class="ring">
              <svg viewBox="0 0 100 100" aria-hidden="true"><circle class="rbg" cx="50" cy="50" r="42"/><circle class="rfg" id="ringFg" cx="50" cy="50" r="42"/></svg>
              <b id="ringPct"></b>
            </div>
            <div>
              <p class="pg-pages"><svg><use href="#i-book"/></svg><span id="pgPages"></span></p>
              <small>pages</small><br>
              <button type="button" class="link" id="editPageBtn"><svg><use href="#i-pencil"/></svg>Update page</button>
            </div>
          </div>
        </section>
      </div>

      <figure class="closing" id="closing" aria-label="A quote from your collection">
        <blockquote id="pQuote"></blockquote>
        <figcaption id="pSrc"></figcaption>
      </figure>
    </div>
  </section>
</div>

<!-- Sesi baca: timer lalu ringkasan -->
<dialog id="sessionDialog" class="dlg" aria-labelledby="t-timer">
  <div id="stTimer">
    <div class="t-head">
      <p class="t-kicker">Between The Lines</p>
      <h2 id="t-timer">A Little Time for Reading</h2>
      <p class="t-book" id="tBook"></p>
    </div>
    <div class="t-body">
      <div class="t-cover" id="tCover"></div>
      <div>
        <p class="t-time" id="tTime" role="timer">00:00</p>
        <p class="t-label" id="tLabel">Time elapsed</p>
        <p><span class="chip" id="tChip">Reading in progress</span></p>
        <p class="t-label" id="tTarget"></p>
      </div>
    </div>
    <div class="t-box">
      <p class="t-msg">Take your time. Enjoy every page.</p>
      <div class="t-ctrl">
        <button type="button" class="cbtn" id="pauseBtn"><i class="soft"><svg id="pauseIcon"><use href="#i-pause"/></svg></i><span id="pauseLabel">Pause</span></button>
        <button type="button" class="cbtn" id="finishBtn"><i class="dark"><svg><use href="#i-stop"/></svg></i><span>Finish Reading</span></button>
      </div>
    </div>
    <p class="t-foot">A little progress is still progress.</p>
  </div>

  <form id="stDone" hidden novalidate>
    <div class="d-head">
      <svg class="d-icon"><use href="#i-heartbook"/></svg>
      <h2>Session Completed!</h2>
      <p>You made time for yourself today.</p>
      <p class="d-note" id="dNote" hidden>Your timer has finished.</p>
    </div>
    <div class="d-stats">
      <div class="d-stat"><b id="dMin">0</b><small>Minutes</small></div>
      <div class="d-stat"><b id="dPages">–</b><small>Pages</small></div>
      <div class="d-stat"><b id="dRange">–</b><small>Pages read</small></div>
    </div>
    <div class="field d-field">
      <label for="endPage">Which page did you stop on? <b class="req">*</b></label>
      <input id="endPage" type="number" inputmode="numeric" min="1" placeholder="">
      <p class="err" id="endErr"></p>
    </div>
    <fieldset class="moods-wrap">
      <legend>How do you feel after reading? <span>(optional)</span></legend>
      <div class="moods" id="moods"></div>
    </fieldset>
    <button type="submit" class="btn wide">Save My Session</button>
    <button type="button" class="link center" id="discardBtn">Don't save this session</button>
  </form>
</dialog>

<dialog id="quoteDialog" class="dlg" aria-labelledby="t-addq">
  <form id="quoteForm" novalidate>
    <h2 id="t-addq">Add a quote</h2>
    <div class="field"><label for="qText">Quote <b class="req">*</b></label><textarea id="qText" rows="3" required placeholder="Type the line you want to remember..."></textarea><p class="err"></p></div>
    <div class="field"><label for="qPage">Page number</label><input id="qPage" type="number" min="1" placeholder="e.g. 128"><p class="err"></p></div>
    <div class="dlg-actions"><button type="button" class="btn outline" data-close>Cancel</button><button type="submit" class="btn">Save quote</button></div>
  </form>
</dialog>

<dialog id="pageDialog" class="dlg" aria-labelledby="t-page">
  <form id="pageForm" novalidate>
    <h2 id="t-page">Update your page</h2>
    <div class="field"><label for="pageNum">Which page are you on? <b class="req">*</b></label><input id="pageNum" type="number" inputmode="numeric" min="0" required><p class="err"></p></div>
    <div class="dlg-actions"><button type="button" class="btn outline" data-close>Cancel</button><button type="submit" class="btn">Save</button></div>
  </form>
</dialog>

<dialog id="historyDialog" class="dlg" aria-labelledby="t-hist">
  <h2 id="t-hist">Reading History</h2>
  <ul class="hist" id="histList"></ul>
  <div class="dlg-actions"><button type="button" class="btn" data-close>Close</button></div>
</dialog>

<script>
window.DB_BOOKS = <?= json_encode($daftar_buku, JSON_UNESCAPED_UNICODE) ?>;
window.DB_SESSIONS = <?= json_encode($daftar_sesi, JSON_UNESCAPED_UNICODE) ?>;
window.DB_QUOTES = <?= json_encode($daftar_kutipan, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="js/sidebar.js"></script>
<script src="js/store.js?v=2"></script>
<script src="js/quotes.js"></script>
<script src="js/book.js?v=2"></script>
</body>
</html>