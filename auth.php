<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['id_pengguna'])) {
    // Jika dipanggil oleh fetch() API, kirim status JSON 401
    if (basename($_SERVER['SCRIPT_NAME']) === 'api_book.php') {
        header('Content-Type: application/json', true, 401);
        echo json_encode(['ok' => false, 'msg' => 'Session expired. Please log in again.']);
        exit;
    }
    header('Location: login.php');
    exit;
}

$id_pengguna = (int) $_SESSION['id_pengguna'];
?>