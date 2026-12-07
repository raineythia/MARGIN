<?php
require 'koneksi.php';
header('Content-Type: application/json');

$id_pengguna = 1; // Akun Suha
$input = json_decode(file_get_contents('php://input'), true);
$aksi = $input['action'] ?? '';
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
?>