<?php
require 'koneksi.php';
header('Content-Type: application/json');

require 'auth.php';

if(isset($_POST['action']) && $_POST['action'] === 'upload_avatar'){
    $dir = __DIR__ . '/img/pfp/';
    if(!is_dir($dir)) mkdir($dir, 0777, true);

    // Hapus foto lama dengan id_pengguna yang sama
    foreach(glob($dir . 'user_' . $id_pengguna . '.*') as $old) @unlink($old);

    if(!empty($_POST['remove_photo'])){
        echo json_encode(['ok' => true, 'src' => null]);
        exit;
    }

    if(!empty($_FILES['photo']['tmp_name'])){
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if(!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'jfif'])) $ext = 'jpg';
        $nama_file = 'user_' . $id_pengguna . '.' . $ext;
        if(move_uploaded_file($_FILES['photo']['tmp_name'], $dir . $nama_file)){
            echo json_encode(['ok' => true, 'src' => 'img/pfp/' . $nama_file . '?t=' . time()]);
            exit;
        }
    }
    echo json_encode(['ok' => false, 'msg' => 'Failed to upload photo.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$aksi = $input['action'] ?? '';

if($aksi === 'update_profile'){
    $nama  = mysqli_real_escape_string($conn, trim($input['name'] ?? ''));
    $email = mysqli_real_escape_string($conn, trim($input['email'] ?? ''));
    $pw_lama = $input['current_password'] ?? '';
    $pw_baru = $input['new_password'] ?? '';

    if($nama === '' || $email === ''){
        echo json_encode(['ok' => false, 'msg' => 'Name and email are required.']);
        exit;
    }

    // Jika pengguna mengisi form ganti password
    if($pw_baru !== ''){
        $q_u = mysqli_query($conn, "SELECT kata_sandi FROM pengguna WHERE id_pengguna = $id_pengguna LIMIT 1");
        $row_u = mysqli_fetch_assoc($q_u);
        $hash_db = $row_u['kata_sandi'] ?? '';

        // Cek password lama (mendukung password_hash maupun plain text awal)
        $cocok = password_verify($pw_lama, $hash_db) || ($pw_lama === $hash_db);
        if(!$cocok){
            echo json_encode(['ok' => false, 'msg' => 'Current password is incorrect.']);
            exit;
        }
        $hash_baru = mysqli_real_escape_string($conn, password_hash($pw_baru, PASSWORD_DEFAULT));
        mysqli_query($conn, "UPDATE pengguna SET nama = '$nama', email = '$email', kata_sandi = '$hash_baru' WHERE id_pengguna = $id_pengguna");
    } else {
        mysqli_query($conn, "UPDATE pengguna SET nama = '$nama', email = '$email' WHERE id_pengguna = $id_pengguna");
    }

    echo json_encode(['ok' => true]);
    exit;
}

$id_buku = (int) ($input['bookId'] ?? 0);

if($id_buku <= 0){
    echo json_encode(['ok' => false, 'msg' => 'ID buku tidak valid']);
    exit;
}

$q_kol = mysqli_query($conn, "SELECT id_koleksi FROM koleksi_rak WHERE id_pengguna = $id_pengguna AND id_buku = $id_buku LIMIT 1");
if(mysqli_num_rows($q_kol) === 0){
    echo json_encode(['ok' => false, 'msg' => 'Buku tidak ditemukan di rak']);
    exit;
}
$id_koleksi = (int) mysqli_fetch_assoc($q_kol)['id_koleksi'];

$status_rev = [
    'want'      => 'Want to Read',
    'reading'   => 'Currently Reading',
    'completed' => 'Completed',
    'hold'      => 'On Hold'
];

if($aksi === 'update_progress'){
    $status_db = $status_rev[$input['status'] ?? 'want'] ?? 'Want to Read';
    $last = (int) ($input['last'] ?? 0);
    $started = !empty($input['started']) ? "'" . mysqli_real_escape_string($conn, $input['started']) . "'" : "NULL";

    mysqli_query($conn, "UPDATE koleksi_rak SET status_baca = '$status_db', halaman_terakhir = $last, tanggal_mulai = $started WHERE id_koleksi = $id_koleksi");
    echo json_encode(['ok' => true]);
}
elseif($aksi === 'add_quote'){
    $teks = mysqli_real_escape_string($conn, trim($input['text'] ?? ''));
    $hal = !empty($input['page']) ? (int) $input['page'] : "NULL";

    mysqli_query($conn, "INSERT INTO kutipan (id_koleksi, teks_kutipan, nomor_halaman) VALUES ($id_koleksi, '$teks', $hal)");
    echo json_encode(['ok' => true, 'id' => mysqli_insert_id($conn)]);
}
elseif($aksi === 'add_session'){
    $tgl = mysqli_real_escape_string($conn, $input['date'] ?? date('Y-m-d'));
    $start = (int) ($input['start'] ?? 1);
    $end = (int) ($input['end'] ?? 1);
    $menit = (int) ($input['minutes'] ?? 1);

    mysqli_query($conn, "INSERT INTO sesi_baca (id_koleksi, tanggal_sesi, halaman_awal, halaman_akhir, durasi)
                         VALUES ($id_koleksi, '$tgl', $start, $end, $menit)");

    $status_db = $status_rev[$input['status'] ?? 'reading'] ?? 'Currently Reading';
    $started = !empty($input['started']) ? "'" . mysqli_real_escape_string($conn, $input['started']) . "'" : "NULL";
    mysqli_query($conn, "UPDATE koleksi_rak SET status_baca = '$status_db', halaman_terakhir = $end, tanggal_mulai = $started WHERE id_koleksi = $id_koleksi");

    echo json_encode(['ok' => true]);
}
elseif($aksi === 'save_journal'){
    $isi = mysqli_real_escape_string($conn, trim($input['text'] ?? ''));
    $tgl = mysqli_real_escape_string($conn, $input['date'] ?? date('Y-m-d'));
    $mood_nama = mysqli_real_escape_string($conn, ucfirst($input['mood'] ?? ''));
    $id_jurnal = (int) ($input['id'] ?? 0);

    // Cari atau masukkan nama_mood ke tabel mood
    $id_mood = "NULL";
    if($mood_nama !== ''){
        $q_mood = mysqli_query($conn, "SELECT id_mood FROM mood WHERE nama_mood = '$mood_nama' LIMIT 1");
        if($q_mood && mysqli_num_rows($q_mood) > 0){
            $id_mood = (int) mysqli_fetch_assoc($q_mood)['id_mood'];
        } else {
            mysqli_query($conn, "INSERT INTO mood (nama_mood) VALUES ('$mood_nama')");
            $id_mood = mysqli_insert_id($conn);
        }
    }

    // Deteksi nama kolom teks & tanggal asli di tabel jurnal tanpa mengubah struktur DB
    $cols = [];
    $qc = mysqli_query($conn, "SHOW COLUMNS FROM jurnal");
    while($c = mysqli_fetch_assoc($qc)) $cols[] = $c['Field'];

    $col_isi = in_array('isi_jurnal', $cols) ? 'isi_jurnal' : (in_array('isi_refleksi', $cols) ? 'isi_refleksi' : 'isi');
    $col_tgl = in_array('tanggal_jurnal', $cols) ? 'tanggal_jurnal' : (in_array('tanggal_tulis', $cols) ? 'tanggal_tulis' : 'tanggal');

    // Cek apakah jurnal sudah ada di DB
    $cek_ada = ($id_jurnal > 0) ? mysqli_query($conn, "SELECT id_jurnal FROM jurnal WHERE id_jurnal = $id_jurnal") : false;
    if($cek_ada && mysqli_num_rows($cek_ada) > 0){
        mysqli_query($conn, "UPDATE jurnal SET id_koleksi = $id_koleksi, id_mood = $id_mood, `$col_isi` = '$isi', `$col_tgl` = '$tgl' WHERE id_jurnal = $id_jurnal");
        echo json_encode(['ok' => true, 'id' => $id_jurnal]);
    } else {
        mysqli_query($conn, "INSERT INTO jurnal (id_koleksi, id_mood, `$col_isi`, `$col_tgl`) VALUES ($id_koleksi, $id_mood, '$isi', '$tgl')");
        echo json_encode(['ok' => true, 'id' => mysqli_insert_id($conn)]);
    }
}
elseif($aksi === 'delete_journal'){
    $id_jurnal = (int) ($input['id'] ?? 0);
    if($id_jurnal > 0){
        mysqli_query($conn, "DELETE FROM jurnal WHERE id_jurnal = $id_jurnal");
    }
    echo json_encode(['ok' => true]);
}
?>