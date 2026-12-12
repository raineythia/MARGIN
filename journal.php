<?php
require 'koneksi.php';
require 'auth.php';

// 1. Ambil daftar buku milik pengguna
$sql_rak = "SELECT kr.id_koleksi, kr.status_baca, kr.halaman_terakhir,
                   b.id_buku, b.judul, b.jumlah_halaman, b.sampul,
                   GROUP_CONCAT(pn.nama_penulis SEPARATOR ', ') AS penulis
            FROM koleksi_rak kr
            JOIN buku b ON kr.id_buku = b.id_buku
            LEFT JOIN ditulis_oleh d ON b.id_buku = d.id_buku
            LEFT JOIN penulis pn ON d.id_penulis = pn.id_penulis
            WHERE kr.id_pengguna = $id_pengguna
            GROUP BY kr.id_koleksi
            ORDER BY b.judul ASC";
$res_rak = mysqli_query($conn, $sql_rak);
$daftar_buku = [];
$status_map = ['Want to Read' => 'want', 'Currently Reading' => 'reading', 'Completed' => 'completed', 'On Hold' => 'hold'];

while($row = mysqli_fetch_assoc($res_rak)){
    $daftar_buku[] = [
        'id'      => (int) $row['id_buku'],
        'title'   => $row['judul'],
        'author'  => $row['penulis'] ?? 'Unknown Author',
        'pages'   => (int) $row['jumlah_halaman'],
        'status'  => $status_map[$row['status_baca']] ?? 'want',
        'last'    => (int) $row['halaman_terakhir'],
        'cover'   => !empty($row['sampul']) ? $row['sampul'] : null
    ];
}

// 2. Ambil daftar jurnal dari tabel 'jurnal' milik pengguna
$daftar_jurnal = [];
$sql_jurnal = "SELECT j.*, kr.id_buku, LOWER(m.nama_mood) AS mood
               FROM jurnal j
               JOIN koleksi_rak kr ON j.id_koleksi = kr.id_koleksi
               LEFT JOIN mood m ON j.id_mood = m.id_mood
               WHERE kr.id_pengguna = $id_pengguna
               ORDER BY j.id_jurnal DESC";
$res_jurnal = mysqli_query($conn, $sql_jurnal);
if($res_jurnal){
    while($j = mysqli_fetch_assoc($res_jurnal)){
        $daftar_jurnal[] = [
            'id'     => (int) $j['id_jurnal'],
            'bookId' => (int) $j['id_buku'],
            'title'  => $j['judul_jurnal'] ?? ($j['judul'] ?? ''),
            'topic'  => $j['topik'] ?? '',
            'mood'   => $j['mood'] ?: '',
            'date'   => $j['tanggal_tulis'] ?? ($j['tanggal_jurnal'] ?? ($j['tanggal'] ?? date('Y-m-d'))),
            'text'   => $j['isi_jurnal'] ?? ($j['isi_refleksi'] ?? ($j['isi'] ?? '')),
            'items'  => []
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Between The Lines Journal · MARGIN : Between The Lines</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/page-card.css">
<link rel="stylesheet" href="css/journal.css">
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
  <symbol id="i-trash" viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/></symbol>
  <symbol id="i-image" viewBox="0 0 24 24"><path d="M4 5h16v14H4zM4 16l5-5 4 4 3-3 4 4M9 9h.01"/></symbol>
  <symbol id="i-minus" viewBox="0 0 24 24"><path d="M5 12h14"/></symbol>
  <symbol id="i-rotl" viewBox="0 0 24 24"><path d="M3 3v5h5M3.500 8A9 9 0 112.800 14"/></symbol>
  <symbol id="i-rotr" viewBox="0 0 24 24"><path d="M21 3v5h-5M20.500 8A9 9 0 1021.200 14"/></symbol>
  <symbol id="i-front" viewBox="0 0 24 24"><path d="M12 3l9 5-9 5-9-5zM3 13l9 5 9-5"/></symbol>
  <symbol id="i-happy" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9 10h.01M15 10h.01"/><path d="M8.500 14c1 1.800 2.100 2.600 3.500 2.600s2.500-.8 3.500-2.600"/></symbol>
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
    <a href="bookshelf.php" title="My Bookshelf"><svg><use href="#i-book"/></svg><span>My Bookshelf</span></a>
    <a href="journal.php" class="active" title="Between The Lines Journal" aria-current="page"><svg><use href="#i-feather"/></svg><span>Between The Lines Journal</span></a>
    <a href="recap.php" title="Stats &amp; Recap"><svg><use href="#i-chart"/></svg><span>Stats &amp; Recap</span></a>
    <a href="profile.php" title="Profile"><svg><use href="#i-user"/></svg><span>Profile</span></a>
  </nav>
  <div class="side-art"><svg viewBox="0 0 120 120"><use href="#i-branch"/></svg></div>
</aside>


<div class="main">
  <header class="topbar">
    <button class="toggle" id="toggle" aria-label="Toggle menu" aria-expanded="true"><svg><use href="#i-menu"/></svg></button>
  </header>

  <section class="add-card" aria-label="Between The Lines Journal">
    <svg class="deco branch" viewBox="0 0 120 120" aria-hidden="true"><use href="#i-branch"/></svg>
    <svg class="deco bow" viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg>

    <!-- ===== DAFTAR JURNAL (histori) ===== -->
    <div id="listView">
      <div class="add-head">
        <h1 id="t-j"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Between The Lines Journal</h1>
        <p>A little space for your thoughts.</p>
        <div class="divider"><svg viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg></div>
      </div>

      <div class="j-tools">
        <div class="search">
          <label for="q" class="sr">Search your entries</label>
          <svg><use href="#i-search"/></svg>
          <input id="q" type="search" placeholder="Search your entries...">
        </div>
        <div class="sel">
          <label for="bookFilter" class="sr">Filter by book</label>
          <select id="bookFilter"></select>
        </div>
        <button type="button" class="btn" id="newBtn"><svg><use href="#i-plus"/></svg>New Entry</button>
      </div>
      <p class="count" id="count"></p>
      <p class="toast" id="toast" role="status" aria-live="polite"></p>

      <div id="entries"></div>

      <div class="empty" id="empty" hidden>
        <svg class="empty-icon" aria-hidden="true"><use href="#i-feather"/></svg>
        <p id="emptyText"></p>
        <p class="empty-sub" id="emptySub"></p>
        <button type="button" class="btn soft" id="emptyNew"><svg><use href="#i-plus"/></svg>Write an Entry</button>
        <a href="add-book.php" class="btn soft" id="emptyAdd" hidden><svg><use href="#i-plus"/></svg>Add a Book</a>
        <button type="button" class="btn soft" id="emptyReset" hidden>Show all entries</button>
      </div>
    </div>

    <!-- ===== EDITOR ===== -->
    <div id="editView" hidden>
      <div class="ed-bar">
        <button type="button" class="back" id="backBtn"><svg><use href="#i-back"/></svg>Entries</button>
        <h2 id="edTitle">New Entry</h2>
        <div class="ed-actions">
          <button type="button" class="btn outline" id="delBtn" hidden><svg><use href="#i-trash"/></svg>Delete</button>
          <button type="button" class="btn" id="saveBtn"><span id="saveLabel">Save Entry</span></button>
        </div>
      </div>
      <p class="err" id="saveErr" role="alert"></p>

      <div class="ed-grid">
        <div class="ed-main">
          <label for="eTitle" class="sr">Entry title</label>
          <input id="eTitle" class="ed-title" type="text" maxlength="80" placeholder="Give this entry a title...">
          <p class="hint"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg><span id="promptText"></span> <button type="button" class="link" id="promptBtn">Another idea</button></p>

          <div class="paper" id="paper">
            <label for="eText" class="sr">Journal text</label>
            <textarea id="eText" placeholder="Write what you felt, noticed, or want to remember..."></textarea>
            <div class="layer" id="layer"></div>
          </div>

          <div class="sel-tools" id="selTools" role="toolbar" aria-label="Selected sticker or photo">
            <span class="sel-name" id="selName">Tap a sticker or photo to select it</span>
            <button type="button" class="ic" data-act="smaller" aria-label="Make smaller" title="Smaller"><svg><use href="#i-minus"/></svg></button>
            <button type="button" class="ic" data-act="larger" aria-label="Make larger" title="Larger"><svg><use href="#i-plus"/></svg></button>
            <button type="button" class="ic" data-act="rotl" aria-label="Rotate left" title="Rotate left"><svg><use href="#i-rotl"/></svg></button>
            <button type="button" class="ic" data-act="rotr" aria-label="Rotate right" title="Rotate right"><svg><use href="#i-rotr"/></svg></button>
            <button type="button" class="ic" data-act="front" aria-label="Bring to front" title="Bring to front"><svg><use href="#i-front"/></svg></button>
            <button type="button" class="ic" data-act="remove" aria-label="Remove from page" title="Remove"><svg><use href="#i-trash"/></svg></button>
          </div>
          <p class="meta-line"><span id="wc">0 words</span><span id="dirtyNote"></span></p>
        </div>

        <aside class="ed-side">
          <section class="bpanel" aria-labelledby="t-about">
            <h2 id="t-about"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>About This Entry</h2>
            <div class="field">
              <label for="eBook">Book <b class="req">*</b></label>
              <select id="eBook"></select>
              <p class="book-sum" id="bookSum"></p>
            </div>
            <div class="field">
              <label for="eDate">Date</label>
              <input id="eDate" type="date">
            </div>
            <fieldset class="moods-wrap">
              <legend>How did you feel? <b class="req">*</b></legend>
              <div class="moods" id="moods"></div>
              <p class="err" id="moodErr"></p>
            </fieldset>
            <fieldset class="topics-wrap">
              <legend>Topic <span>(optional)</span></legend>
              <div class="topics" id="topics"></div>
            </fieldset>
          </section>

          <section class="bpanel" aria-labelledby="t-deco">
            <h2 id="t-deco"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Decorate Your Journal</h2>
            <div class="stk-grid" id="stkGrid"></div>
            <button type="button" class="btn soft wide" id="photoBtn"><svg><use href="#i-image"/></svg>Add Photo</button>
            <input type="file" id="photoFile" accept="image/*" hidden>
            <p class="err" id="photoErr" role="alert"></p>
            <p class="note">Tap an item to add it, then drag it anywhere on the page.</p>
          </section>
        </aside>
      </div>
    </div>
  </section>
</div>

<dialog id="discardDlg" class="dlg" aria-labelledby="t-disc">
  <h2 id="t-disc">Leave without saving?</h2>
  <p>Your changes to this entry haven't been saved yet.</p>
  <div class="dlg-actions"><button type="button" class="btn outline" id="keepBtn">Keep writing</button><button type="button" class="btn" id="discardBtn">Leave</button></div>
</dialog>
<dialog id="deleteDlg" class="dlg" aria-labelledby="t-del">
  <h2 id="t-del">Delete this entry?</h2>
  <p>This page of your journal will be removed for good.</p>
  <div class="dlg-actions"><button type="button" class="btn outline" id="delNo">Keep it</button><button type="button" class="btn" id="delYes">Delete</button></div>
</dialog>

<script>
window.DB_BOOKS = <?= json_encode($daftar_buku, JSON_UNESCAPED_UNICODE) ?>;
window.DB_JOURNALS = <?= json_encode($daftar_jurnal, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="js/sidebar.js"></script>
<script src="js/store.js?v=3"></script>
<script src="js/stickers.js"></script>
<script src="js/journal.js?v=3"></script>
</body>
</html>