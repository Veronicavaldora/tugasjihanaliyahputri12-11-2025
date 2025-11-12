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
$nama = trim($_POST['nama_barang'] ?? '');
$jml = trim($_POST['jml_barang'] ?? '0');
$deskripsi = trim($_POST['deskripsi_barang'] ?? '');

if ($kode === '' || $nama === '' || $jml === '') {
    $_SESSION['msg'] = ['type' => 'warning', 'text' => 'Kolom wajib belum diisi.'];
    header('Location: edit_barang.php?kode_barang=' . urlencode($kode));
    exit;
}

$stmt = mysqli_prepare($koneksi, "UPDATE barang SET nama_barang = ?, jml_barang = ?, deskripsi_barang = ? WHERE kode_barang = ?");
if (!$stmt) {
    $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Gagal menyiapkan query: ' . mysqli_error($koneksi)];
    header('Location: view_barang.php');
    exit;
}

mysqli_stmt_bind_param($stmt, 'siss', $nama, $jml, $deskripsi, $kode);
if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) >= 0) {
        $_SESSION['msg'] = ['type' => 'success', 'text' => 'Data berhasil diperbarui.'];
    } else {
        $_SESSION['msg'] = ['type' => 'info', 'text' => 'Tidak ada perubahan data.'];
    }
} else {
    $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Gagal memperbarui data: ' . mysqli_stmt_error($stmt)];
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
header('Location: view_barang.php');
exit;
?>