<?php
session_start();
include "koneksi.php";


if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Token CSRF tidak valid.'];
    header('Location: view_barang.php');
    exit;
}

$kode = trim($_POST['kode_barang'] ?? '');
$nama = trim($_POST['nama_barang'] ?? '');
$jumlah = trim($_POST['jml_barang'] ?? '0');
$deskripsi = trim($_POST['deskripsi_barang'] ?? '');


if ($kode === '' || $nama === '' || $jumlah === '') {
    $_SESSION['msg'] = ['type' => 'warning', 'text' => 'Semua kolom wajib diisi.'];
    header('Location: tambah_barang.php');
    exit;
}


$stmt = mysqli_prepare($koneksi, "INSERT INTO barang (kode_barang, nama_barang, jml_barang, deskripsi_barang) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Gagal menyiapkan penyimpanan: ' . mysqli_error($koneksi)];
    header('Location: tambah_barang.php');
    exit;
}

mysqli_stmt_bind_param($stmt, 'ssis', $kode, $nama, $jumlah, $deskripsi);
if (mysqli_stmt_execute($stmt)) {
    $_SESSION['msg'] = ['type' => 'success', 'text' => 'Data berhasil disimpan.'];
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    header('Location: view_barang.php');
    exit;
} else {
    $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Gagal menyimpan data: ' . mysqli_stmt_error($stmt)];
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    header('Location: tambah_barang.php');
    exit;
}

?>
