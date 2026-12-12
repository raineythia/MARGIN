<?php
require 'koneksi.php';
require 'auth.php';

// Ambil nama & foto profil pengguna untuk avatar kanan atas
$q_user = mysqli_query($conn, "SELECT nama FROM pengguna WHERE id_pengguna = $id_pengguna LIMIT 1");
$nama_user = ($q_user && mysqli_num_rows($q_user) > 0) ? mysqli_fetch_assoc($q_user)['nama'] : 'Suha';
$inisial_user = strtoupper(mb_substr($nama_user, 0, 1));
$avatar_files = glob(__DIR__ . '/img/pfp/user_' . $id_pengguna . '.*');
$avatar_url = !empty($avatar_files) ? 'img/pfp/' . basename($avatar_files[0]) . '?t=' . filemtime($avatar_files[0]) : '';

// 1. Statistik perjalanan membaca
$q_done = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM koleksi_rak WHERE id_pengguna = $id_pengguna AND status_baca = 'Completed'");
$books_finished = (int) mysqli_fetch_assoc($q_done)['jml'];

$q_pages = mysqli_query($conn, "SELECT COALESCE(SUM(CASE WHEN kr.status_baca = 'Completed' THEN b.jumlah_halaman ELSE kr.halaman_terakhir END), 0) AS total_hal
                                FROM koleksi_rak kr JOIN buku b ON kr.id_buku = b.id_buku
                                WHERE kr.id_pengguna = $id_pengguna");
$total_pages = (int) mysqli_fetch_assoc($q_pages)['total_hal'];

$q_time = mysqli_query($conn, "SELECT COALESCE(SUM(sb.durasi), 0) AS total_menit
                               FROM sesi_baca sb JOIN koleksi_rak kr ON sb.id_koleksi = kr.id_koleksi
                               WHERE kr.id_pengguna = $id_pengguna");
$total_menit = (int) mysqli_fetch_assoc($q_time)['total_menit'];
$jam_baca = floor($total_menit / 60);
$sisa_menit = $total_menit % 60;
$label_waktu = $jam_baca > 0 ? $jam_baca . 'h' . ($sisa_menit > 0 ? ' ' . $sisa_menit . 'm' : '') : $sisa_menit . 'm';

// 2. Buku yang sedang dibaca
$sql_now = "SELECT kr.id_koleksi, kr.status_baca, kr.halaman_terakhir, b.id_buku, b.judul, b.jumlah_halaman, b.sampul,
                   GROUP_CONCAT(pn.nama_penulis SEPARATOR ', ') AS penulis
            FROM koleksi_rak kr
            JOIN buku b ON kr.id_buku = b.id_buku
            LEFT JOIN ditulis_oleh d ON b.id_buku = d.id_buku
            LEFT JOIN penulis pn ON d.id_penulis = pn.id_penulis
            WHERE kr.id_pengguna = $id_pengguna
            GROUP BY kr.id_koleksi
            ORDER BY (kr.status_baca = 'Currently Reading') DESC, kr.id_koleksi DESC
            LIMIT 1";
$res_now = mysqli_query($conn, $sql_now);
$now_book = mysqli_fetch_assoc($res_now);

// 3. Semua judul buku untuk pilihan autocomplete di dialog Add Quote
$q_all = mysqli_query($conn, "SELECT b.id_buku, b.judul FROM koleksi_rak kr JOIN buku b ON kr.id_buku = b.id_buku WHERE kr.id_pengguna = $id_pengguna ORDER BY b.judul ASC");
$rak_judul = [];
while($r = mysqli_fetch_assoc($q_all)) $rak_judul[] = $r;

// 4. Kutipan milik pengguna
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

// 5. Entri jurnal terbaru (aman untuk berbagai nama tabel jurnal)
$last_journal = null;
foreach(['jurnal_refleksi', 'jurnal', 'refleksi'] as $tbl){
    $cek = mysqli_query($conn, "SHOW TABLES LIKE '$tbl'");
    if($cek && mysqli_num_rows($cek) > 0){
        $q_j = mysqli_query($conn, "SELECT * FROM $tbl ORDER BY 1 DESC LIMIT 1");
        if($q_j && mysqli_num_rows($q_j) > 0){
            $rj = mysqli_fetch_assoc($q_j);
            $last_journal = [
                'isi'     => $rj['isi_jurnal'] ?? ($rj['isi_refleksi'] ?? ($rj['isi'] ?? ($rj['catatan'] ?? ''))),
                'tanggal' => $rj['tanggal_jurnal'] ?? ($rj['tanggal'] ?? date('Y-m-d'))
            ];
        }
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MARGIN : Between The Lines</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/home.css">
</head>
<body>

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
    <a href="home.php" class="active" title="Home"><svg><use href="#i-home"/></svg><span>Home</span></a>
    <a href="bookshelf.php" title="My Bookshelf"><svg><use href="#i-book"/></svg><span>My Bookshelf</span></a>
    <a href="journal.php" title="Between The Lines Journal"><svg><use href="#i-feather"/></svg><span>Between The Lines Journal</span></a>
    <a href="recap.php" title="Stats &amp; Recap"><svg><use href="#i-chart"/></svg><span>Stats &amp; Recap</span></a>
    <a href="profile.php" title="Profile"><svg><use href="#i-user"/></svg><span>Profile</span></a>
  </nav>
  <div class="side-art"><svg viewBox="0 0 120 120"><use href="#i-branch"/></svg></div>
</aside>

<div class="main">
  <header class="topbar">
    <button class="toggle" id="toggle" aria-label="Toggle menu" aria-expanded="true"><svg><use href="#i-menu"/></svg></button>
    <label class="search">
      <svg><use href="#i-search"/></svg>
      <input type="search" placeholder="Search for a book..." aria-label="Search for a book">
    </label>
    <div class="avatar" onclick="location.href='profile.php'" title="Profile" style="cursor:pointer;overflow:hidden;padding:0;">
      <?php if($avatar_url): ?>
        <img src="<?= htmlspecialchars($avatar_url) ?>" alt="Profile picture" style="width:40px;height:40px;border-radius:50%;object-fit:cover;display:block;">
      <?php else: ?>
        <i><?= htmlspecialchars($inisial_user) ?></i>
      <?php endif; ?>
    </div>
  </header>

  <section class="hero" aria-label="Quote of the moment">
    <div class="petals" aria-hidden="true">
      <svg class="p1" viewBox="0 0 120 120"><use href="#i-branch"/></svg>
      <svg class="p2" viewBox="0 0 120 120"><use href="#i-branch"/></svg>
    </div>
    <div class="quote-box" id="quoteBox" aria-live="polite">
      <blockquote id="quoteText">“Be selfish,” he whispered. “Be brave.”</blockquote>
      <cite id="quoteSrc">Babel, or the Necessity of Violence · R.F. Kuang</cite>
    </div>
    <div class="hero-actions">
      <button class="btn soft" id="openAdd" type="button"><svg><use href="#i-plus"/></svg>Add quote</button>
      <button class="shuffle" id="shuffle" type="button" aria-label="Show another quote"><svg><use href="#i-shuffle"/></svg></button>
    </div>
  </section>

  <div class="grid">
    <div class="stack">
      <section class="panel" aria-labelledby="t-recap">
        <div class="row">
          <h2 id="t-recap"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Your Reading Journey</h2>
          <a href="recap.php" class="more">View Details <svg><use href="#i-arrow"/></svg></a>
        </div>
        <div class="recap">
          <div class="stat"><svg><use href="#i-book"/></svg><b><?= number_format($books_finished) ?></b><small>Books Finished</small></div>
          <div class="stat"><svg><use href="#i-page"/></svg><b><?= number_format($total_pages) ?></b><small>Total Pages</small></div>
          <div class="stat"><svg><use href="#i-clock"/></svg><b><?= htmlspecialchars($label_waktu) ?></b><small>Reading Time</small></div>
          <p class="note">One more page, one more story.</p>
        </div>
      </section>

      <section class="panel" aria-labelledby="t-now">
        <h2 id="t-now"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Currently Reading</h2>
        <?php if($now_book): 
          $persen = ($now_book['status_baca'] === 'Completed') ? 100 : ($now_book['jumlah_halaman'] > 0 ? min(100, round($now_book['halaman_terakhir'] / $now_book['jumlah_halaman'] * 100)) : 0);
          $hint = $persen >= 100 ? 'Finished! Ready for your next story.' : ($persen >= 50 ? 'Past the halfway mark. Keep turning the pages.' : ($persen > 0 ? 'Off to a great start. Keep reading.' : 'Ready to open the first page.'));
        ?>
        <div class="reading">
          <div class="cover">
            <?php if(!empty($now_book['sampul'])): ?>
              <img src="<?= htmlspecialchars($now_book['sampul']) ?>" alt="Cover of <?= htmlspecialchars($now_book['judul']) ?>" style="width:100%;height:100%;object-fit:cover;border-radius:inherit;">
            <?php else: ?>
              <?= htmlspecialchars($now_book['judul']) ?>
            <?php endif; ?>
          </div>
          <div class="info">
            <h3><?= htmlspecialchars($now_book['judul']) ?></h3>
            <div class="author"><?= htmlspecialchars($now_book['penulis'] ?? 'Unknown Author') ?></div>
            <div class="pbar"><div class="progress" role="progressbar" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100"><i style="width:<?= $persen ?>%"></i></div><span><?= $persen ?>%</span></div>
            <div class="hint"><?= $hint ?></div>
          </div>
          <a href="book.php?id=<?= (int)$now_book['id_buku'] ?>" class="btn">Update Progress <svg><use href="#i-arrow"/></svg></a>
        </div>
        <?php else: ?>
        <div class="reading">
          <div class="info">
            <h3>No book on your shelf yet</h3>
            <div class="hint">Add your first book to start tracking your reading journey.</div>
          </div>
          <a href="add-book.php" class="btn"><svg><use href="#i-plus"/></svg>Add Book</a>
        </div>
        <?php endif; ?>
      </section>
    </div>

    <div class="stack">
      <section class="panel" aria-labelledby="t-journal">
        <div class="row">
          <h2 id="t-journal"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Between The Lines Journal</h2>
          <a href="journal.php" class="more">Open <svg><use href="#i-arrow"/></svg></a>
        </div>
        <?php if($last_journal): ?>
        <div class="entry">
          <q><?= htmlspecialchars(mb_strimwidth($last_journal['isi'], 0, 110, '...')) ?></q>
          <small>Latest entry · <?= date('j F', strtotime($last_journal['tanggal'])) ?></small>
        </div>
        <?php else: ?>
        <div class="entry">
          <q>Some lines quietly stay longer than the story itself.</q>
          <small>No journal entries yet</small>
        </div>
        <?php endif; ?>
        <a href="journal.php" class="btn soft">Write a new entry</a>
      </section>

      <section class="panel ask" aria-labelledby="t-ask">
        <h2 id="t-ask">Reading something new?</h2>
        <p>Give it a place on your shelf and let the story begin.</p>
        <a href="add-book.php" class="btn"><svg><use href="#i-plus"/></svg>Add a book</a>
      </section>
    </div>
  </div>
</div>

<dialog id="quoteDialog" class="dialog" aria-labelledby="t-addq">
  <form id="quoteForm">
    <h2 id="t-addq">Add a quote</h2>
    <label>Quote
      <textarea id="qText" rows="3" required placeholder="Type the line you want to remember..."></textarea>
    </label>
    <label>Book
      <input id="qBook" list="shelfBooks" required placeholder="Choose or type a book title">
    </label>
    <datalist id="shelfBooks">
      <?php foreach($rak_judul as $rj): ?>
        <option value="<?= htmlspecialchars($rj['judul']) ?>">
      <?php endforeach; ?>
    </datalist>
    <label>Page number
      <input id="qPage" type="number" min="1" placeholder="e.g. 128">
    </label>
    <div class="dialog-actions">
      <button type="button" class="btn soft" id="cancelAdd">Cancel</button>
      <button type="submit" class="btn">Save quote</button>
    </div>
  </form>
</dialog>

<script>
window.DB_HOME_QUOTES = <?= json_encode($db_quotes, JSON_UNESCAPED_UNICODE) ?>;
window.DB_SHELF_BOOKS = <?= json_encode($rak_judul, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="js/sidebar.js"></script>
<script src="js/quotes.js"></script>
<script src="js/home.js?v=2"></script>
</body>
</html>