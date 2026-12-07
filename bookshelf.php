<?php
require 'koneksi.php';
$id_pengguna = 1; // Akun Suha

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

while($row = mysqli_fetch_assoc($res_rak)){
    $status_map = [
        'Want to Read'      => 'want',
        'Currently Reading' => 'reading',
        'Completed'         => 'completed',
        'On Hold'           => 'hold'
    ];
    $kode_status = $status_map[$row['status_baca']] ?? 'want';

    $daftar_buku[] = [
        'id'        => (int) $row['id_buku'],
        'title'     => $row['judul'],
        'author'    => $row['penulis'] ?? 'Unknown Author',
        'publisher' => $row['nama_penerbit'] ?? '',
        'year'      => (int) $row['tahun_terbit'],
        'isbn'      => $row['isbn'] ?? '',
        'pages'     => (int) $row['jumlah_halaman'],
        'status'    => $kode_status,
        'last'      => (int) $row['halaman_terakhir'],
        'started'   => $row['tanggal_mulai'],
        'cover'     => !empty($row['sampul']) ? $row['sampul'] : null
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Bookshelf · MARGIN : Between The Lines</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/page-card.css">
<link rel="stylesheet" href="css/bookshelf.css">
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
  <symbol id="i-bookplus" viewBox="0 0 24 24"><path d="M12 7c-2-1.5-5-2-9-2v13c4 0 7 .5 9 2 2-1.5 5-2 9-2v-4M12 7v13M19 3v6M16 6h6"/></symbol>
  <symbol id="i-play" viewBox="0 0 24 24"><path d="M8 5l11 7-11 7z"/></symbol>
  <symbol id="i-bookmark" viewBox="0 0 24 24"><path d="M6 3h12v18l-6-4-6 4z"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></symbol>
  <symbol id="i-pause" viewBox="0 0 24 24"><path d="M8 5v14M16 5v14"/></symbol>
  <symbol id="i-trash" viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/></symbol>
  <symbol id="i-pencil" viewBox="0 0 24 24"><path d="M4 20l1-4L16 5l3 3L8 19zM14 7l3 3"/></symbol>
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

  <section class="add-card" aria-labelledby="t-shelf">
    <svg class="deco branch" viewBox="0 0 120 120" aria-hidden="true"><use href="#i-branch"/></svg>
    <svg class="deco bow" viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg>

    <div class="add-head">
      <h1 id="t-shelf"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>My Bookshelf</h1>
      <p>A collection of stories, big and small.</p>
      <div class="divider"><svg viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg></div>
    </div>

    <div class="shelf-tabs" role="group" aria-label="Filter books by status">
      <button type="button" class="tab" data-filter="all" aria-pressed="true"><svg><use href="#i-book"/></svg><span>All Books</span><small></small></button>
      <button type="button" class="tab" data-filter="want" aria-pressed="false"><svg><use href="#i-bookmark"/></svg><span>Want to Read</span><small></small></button>
      <button type="button" class="tab" data-filter="reading" aria-pressed="false"><svg><use href="#i-book"/></svg><span>Currently Reading</span><small></small></button>
      <button type="button" class="tab" data-filter="completed" aria-pressed="false"><svg><use href="#i-check"/></svg><span>Completed</span><small></small></button>
      <button type="button" class="tab" data-filter="hold" aria-pressed="false"><svg><use href="#i-pause"/></svg><span>On Hold</span><small></small></button>
    </div>

    <div class="tools">
      <div class="search">
        <label for="q" class="sr">Search your shelf</label>
        <svg><use href="#i-search"/></svg>
        <input id="q" type="search" placeholder="Search your shelf...">
      </div>
      <div class="sort">
        <label for="sort" class="sr">Sort books</label>
        <select id="sort">
          <option value="recent">Sort by: Recently Added</option>
          <option value="title">Sort by: Title (A–Z)</option>
          <option value="author">Sort by: Author (A–Z)</option>
          <option value="progress">Sort by: Progress</option>
        </select>
      </div>
      <a href="add-book.php" class="btn"><svg><use href="#i-plus"/></svg>Add Book</a>
    </div>

    <p class="count" id="count" aria-live="polite"></p>
    <div class="shelf-grid" id="grid"></div>

    <div class="empty" id="empty" hidden>
      <svg class="empty-icon" aria-hidden="true"><use href="#i-bookplus"/></svg>
      <p id="emptyText"></p>
      <p class="empty-sub" id="emptySub"></p>
      <a href="add-book.php" class="btn soft" id="emptyAdd"><svg><use href="#i-plus"/></svg>Add a Book</a>
      <button type="button" class="btn soft" id="emptyReset" hidden>Show all books</button>
    </div>

    <div class="shelf-foot">
      <section class="shelf-stats" aria-labelledby="t-stats">
        <h2 id="t-stats"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Reading Shelf Stats</h2>
        <div class="sgrid">
          <div class="sstat"><svg><use href="#i-book"/></svg><b id="sTotal">0</b><small>Total Books</small></div>
          <div class="sstat"><svg><use href="#i-check"/></svg><b id="sDone">0</b><small>Completed</small></div>
          <div class="sstat"><svg><use href="#i-bookmark"/></svg><b id="sNow">0</b><small>Reading Now</small></div>
          <div class="sstat"><svg><use href="#i-page"/></svg><b id="sPages">0</b><small>Pages Read</small></div>
        </div>
      </section>
      <figure class="closing" id="closing" aria-label="A quote from your collection">
        <blockquote id="pQuote"></blockquote>
        <figcaption id="pSrc"></figcaption>
      </figure>
    </div>
  </section>
</div>

<dialog id="confirmDialog" class="confirm" aria-labelledby="t-confirm">
  <h2 id="t-confirm">Remove this book?</h2>
  <p id="confirmText"></p>
  <div class="confirm-actions">
    <button type="button" class="btn outline" id="confirmNo">Keep it</button>
    <button type="button" class="btn" id="confirmYes">Remove</button>
  </div>
</dialog>

<script>window.DB_BOOKS = <?= json_encode($daftar_buku, JSON_UNESCAPED_UNICODE) ?>;</script>
<script src="js/sidebar.js"></script>
<script src="js/store.js"></script>
<script src="js/quotes.js"></script>
<script src="js/bookshelf.js"></script>
</body>
</html>