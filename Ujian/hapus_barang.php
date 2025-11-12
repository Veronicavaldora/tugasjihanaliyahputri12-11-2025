<?php
session_start();
include 'koneksi.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['msg'] = ['type' => 'warning', 'text' => 'Permintaan tidak valid.'];
    header('Location: view_barang.php');
    exit;
}

if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Token CSRF tidak valid.'];
    header('Location: view_barang.php');
    exit;
}

$kode = $_POST['kode_barang'] ?? '';
if ($kode === '') {
    $_SESSION['msg'] = ['type' => 'warning', 'text' => 'Kode barang tidak disediakan.'];
    header('Location: view_barang.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM barang WHERE kode_barang = ?");
if (!$stmt) {
    $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Gagal menyiapkan pernyataan: ' . mysqli_error($koneksi)];
    header('Location: view_barang.php');
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $kode);
if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['msg'] = ['type' => 'success', 'text' => 'Data berhasil dihapus.'];
    } else {
        $_SESSION['msg'] = ['type' => 'info', 'text' => 'Data tidak ditemukan atau sudah dihapus.'];
    }
} else {
    $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Gagal menghapus data: ' . mysqli_stmt_error($stmt)];
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
header('Location: view_barang.php');
exit;

?>
