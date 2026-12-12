<?php
require 'koneksi.php';
require 'auth.php';

$pesan_error = "";

// simpan form
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $judul          = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ''));
  $nama_penulis   = mysqli_real_escape_string($conn, trim($_POST['author'] ?? ''));
  $isbn_input     = trim($_POST['isbn'] ?? '');
  $isbn           = ($isbn_input !== '') ? "'" . mysqli_real_escape_string($conn, $isbn_input) . "'" : "NULL";
  $jumlah_halaman = (int) ($_POST['pages'] ?? 0);
  $tahun_terbit   = (int) ($_POST['year'] ?? 0);
  $id_penerbit    = !empty($_POST['publisher']) ? (int) $_POST['publisher'] : "NULL";

// up sampul
  $nama_sampul = "NULL";
  if(isset($_FILES['cover']) && $_FILES['cover']['error'] !== UPLOAD_ERR_NO_FILE){
      if($_FILES['cover']['error'] === UPLOAD_ERR_OK){
          $ekstensi = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
          if(in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif'])){
              if(!is_dir('img/covers')){
                  mkdir('img/covers', 0777, true);
              }
              $nama_file_baru = time() . '_' . uniqid() . '.' . $ekstensi;
              $tujuan = 'img/covers/' . $nama_file_baru;
              if(move_uploaded_file($_FILES['cover']['tmp_name'], $tujuan)){
                  $nama_sampul = "'" . mysqli_real_escape_string($conn, $tujuan) . "'";
              }
          }
      } else {
          $pesan_error = "Upload gambar gagal (kode error: " . $_FILES['cover']['error'] . ", pastikan ukuran file kurang dari 2MB).";
      }
  }

  if($judul !== '' && $nama_penulis !== '' && $jumlah_halaman > 0 && $tahun_terbit > 0){
    // insert ke tabel buku
    $sql_buku = "INSERT INTO buku (judul, isbn, jumlah_halaman, tahun_terbit, sampul, id_penerbit) VALUES ('$judul', $isbn, $jumlah_halaman, $tahun_terbit, $nama_sampul, $id_penerbit)";
    
    if(mysqli_query($conn, $sql_buku)){
      $id_buku = mysqli_insert_id($conn);

      // insert ke tabel penulis
      $cek_penulis = mysqli_query($conn, "SELECT id_penulis FROM penulis WHERE nama_penulis = '$nama_penulis' LIMIT 1");
      if(mysqli_num_rows($cek_penulis) > 0){
        $id_penulis = mysqli_fetch_assoc($cek_penulis)['id_penulis'];
      } else {
        mysqli_query($conn, "INSERT INTO penulis (nama_penulis) VALUES ('$nama_penulis')");
        $id_penulis = mysqli_insert_id($conn);
      }

      // insert relasi ke tabel ditulis_oleh & koleksi_rak
      mysqli_query($conn, "INSERT INTO ditulis_oleh (id_buku, id_penulis) VALUES ($id_buku, $id_penulis)");
      mysqli_query($conn, "INSERT INTO koleksi_rak (id_pengguna, id_buku, status_baca, halaman_terakhir) VALUES ($id_pengguna, $id_buku, 'Want to Read', 0)");

      header("Location: bookshelf.php?status=added");
      exit;
    } else {
      $pesan_error = "Gagal menyimpan buku: " . mysqli_error($conn);
    }
  } else {
    $pesan_error = "Harap lengkapi semua kolom wajib (*).";
  }
}

// untuk dropdown penerbit
$query_penerbit = mysqli_query($conn, "SELECT id_penerbit, nama_penerbit FROM penerbit ORDER BY id_penerbit ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add a New Book · MARGIN : Between The Lines</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/page-card.css">
<link rel="stylesheet" href="css/add-book.css">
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
  <symbol id="i-camera" viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v12H4zM12 17a4 4 0 100-8 4 4 0 000 8z"/></symbol>
  <symbol id="i-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></symbol>
  <symbol id="i-bookplus" viewBox="0 0 24 24"><path d="M12 7c-2-1.5-5-2-9-2v13c4 0 7 .5 9 2 2-1.5 5-2 9-2v-4M12 7v13M19 3v6M16 6h6"/></symbol>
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
    <div class="avatar"><i>S</i></div>
  </header>

  <section class="add-card" aria-labelledby="t-add">
    <svg class="deco branch" viewBox="0 0 120 120" aria-hidden="true"><use href="#i-branch"/></svg>
    <svg class="deco bow" viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg>

    <a href="bookshelf.php" class="back"><svg><use href="#i-back"/></svg>Back</a>

    <div class="add-head">
      <h1 id="t-add"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg><span id="pageTitle">Add a New Book</span></h1>
      <p id="pageSub">Another book, another story to remember.</p>
      <div class="divider"><svg viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg></div>
    </div>

    <?php if($pesan_error !== ""){ ?>
    <p class="err" style="text-align:center; margin_bottom:1rem;"><?=  htmlspecialchars($pesan_error) ?></p>
    <?php } ?>

    <form id="bookForm" class="add-grid" action="add-book.php" method="POST" enctype="multipart/form-data">
      <!-- Cover: murni upload dari pengguna -->
      <div>
        <div class="drop" id="drop">
          <div class="drop-inner">
            <svg class="drop-icon"><use href="#i-bookplus"/></svg>
            <h2>Upload Book Cover</h2>
            <p>Drag &amp; drop an image here,<br>or click to browse</p>
            <button type="button" class="btn soft" id="chooseBtn"><svg><use href="#i-camera"/></svg>Choose File</button>
          </div>
          <img id="preview" alt="Book cover preview" hidden>
          <button type="button" class="remove" id="removeBtn" aria-label="Remove cover" hidden><svg><use href="#i-x"/></svg></button>
          <input type="file" id="cover" name="cover" accept="image/*" hidden>
        </div>
        <p class="err cover-err" id="coverErr" role="alert"></p>
      </div>

      <!-- Data buku (tabel Buku) -->
      <div class="fields">
        <div class="field">
          <label for="title"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Book Title <b class="req">*</b></label>
          <input id="title" name="title" type="text" required placeholder="Enter the book title...">
          <p class="err"></p>
        </div>
        <div class="field">
          <label for="author"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Author <b class="req">*</b></label>
          <input id="author" name="author" type="text" required placeholder="Enter the author's name...">
          <p class="err"></p>
        </div>
        <div class="field">
          <label for="isbn"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>ISBN</label>
          <input id="isbn" name="isbn" type="text" inputmode="numeric" pattern="[0-9Xx\-]{10,17}" data-msg="Enter a valid ISBN (10 or 13 digits)." placeholder="Enter ISBN...">
          <p class="err"></p>
        </div>
        <div class="two">
          <div class="field">
            <label for="pages"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Total Pages <b class="req">*</b></label>
            <input id="pages" name="pages" type="number" min="1" max="10000" required data-msg="Enter a page count of 1 or more." placeholder="e.g. 320">
            <p class="err"></p>
          </div>
          <div class="field">
            <label for="year"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Publication Year <b class="req">*</b></label>
            <input id="year" name="year" type="number" min="1000" required data-msg="Enter a valid year." placeholder="e.g. 2021">
            <p class="err"></p>
          </div>
        </div>
        <div class="field">
          <label for="publisher"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Publisher <b class="req">*</b></label>
          <!-- Isi option diambil dari tabel Penerbit (backend) -->
          <select id="publisher" name="publisher" required>
            <option value="" selected disabled>Choose a publisher...</option>
            <?php while($pub = mysqli_fetch_assoc($query_penerbit)){ ?>
              <option value="<?= $pub['id_penerbit'] ?>">
                <?= htmlspecialchars($pub['nama_penerbit']) ?>
              </option>
            <?php } ?>
          </select>
          <p class="err"></p>
        </div>

        <div class="actions">
          <a href="bookshelf.php" class="btn outline">Cancel</a>
          <button type="submit" class="btn"><span id="submitLabel">Add Book</span> <svg><use href="#i-plus"/></svg></button>
        </div>
        <p class="status" id="status" role="status" aria-live="polite"></p>
      </div>
    </form>
  </section>
</div>

<script src="js/sidebar.js"></script>
<script>
  const drop = document.getElementById('drop');
  const coverInput = document.getElementById('cover');
  const chooseBtn = document.getElementById('chooseBtn');
  const preview = document.getElementById('preview');
  const removeBtn = document.getElementById('removeBtn');

  chooseBtn.addEventListener('click', () => coverInput.click());
  drop.addEventListener('click', (e) => {
    if(e.target === drop || e.target.closest('.drop-inner')){ coverInput.click(); }
  });
  coverInput.addEventListener('change', () => {
    const file = coverInput.files[0];
    if(file){
      preview.src = URL.createObjectURL(file);
      preview.hidden = false;
      removeBtn.hidden = false;
      drop.querySelector('.drop-inner').hidden = true;
    }
  });
  removeBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    coverInput.value = '';
    preview.hidden = true;
    removeBtn.hidden = true;
    drop.querySelector('.drop-inner').hidden = false;
  });
  </script>
</body>
</html>