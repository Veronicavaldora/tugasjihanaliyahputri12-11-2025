<?php
session_start();
include 'koneksi.php';


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_GET['kode_barang']) || empty($_GET['kode_barang'])) {
    $_SESSION['msg'] = ['type' => 'warning', 'text' => 'Kode barang tidak diberikan.'];
    header('Location: view_barang.php');
    exit;
}

$kode = $_GET['kode_barang'];


$stmt = mysqli_prepare($koneksi, "SELECT kode_barang, nama_barang, jml_barang, deskripsi_barang FROM barang WHERE kode_barang = ?");
if (!$stmt) {
    $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Gagal menyiapkan query: ' . mysqli_error($koneksi)];
    header('Location: view_barang.php');
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $kode);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$item) {
    $_SESSION['msg'] = ['type' => 'info', 'text' => 'Barang tidak ditemukan.'];
    header('Location: view_barang.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: #f5f5f5;
            font-family: Arial, sans-serif;
        }
        
        .navbar {
            background-color: #2c3e50;
            padding: 15px 0;
            margin-bottom: 30px;
        }
        
        .navbar-brand {
            color: white !important;
            font-size: 16px;
            font-weight: bold;
        }
        
        .navbar-brand:hover {
            color: #aaa;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .form-card {
            background: white;
            padding: 25px;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .form-card h2 {
            margin-bottom: 25px;
            color: #2c3e50;
            font-size: 22px;
            font-weight: bold;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #2c3e50;
            font-weight: bold;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2c3e50;
            box-shadow: 0 0 5px rgba(44,62,80,0.2);
        }
        
        .form-group input:disabled {
            background-color: #f0f0f0;
            color: #999;
            cursor: not-allowed;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }
        
        .btn-save {
            flex: 1;
            padding: 10px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
        }
        
        .btn-save:hover {
            background-color: #2980b9;
        }
        
        .btn-cancel {
            flex: 1;
            padding: 10px;
            background-color: #95a5a6;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
        }
        
        .btn-cancel:hover {
            background-color: #7f8c8d;
            color: white;
            text-decoration: none;
        }
        
        @media (max-width: 768px) {
            .form-card {
                padding: 20px;
            }
            
            .form-card h2 {
                font-size: 18px;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="view_barang.php">← Kembali</a>
        </div>
    </nav>

    <div class="container">
        <div class="form-card">
            <h2>Edit Barang</h2>

            <form method="post" action="proses_edit.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="kode_barang" value="<?= htmlspecialchars($item['kode_barang']) ?>">

                <div class="form-group">
                    <label>Kode Barang</label>
                    <input type="text" value="<?= htmlspecialchars($item['kode_barang']) ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Nama Barang *</label>
                    <input type="text" name="nama_barang" value="<?= htmlspecialchars($item['nama_barang']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Jumlah *</label>
                    <input type="number" name="jml_barang" value="<?= htmlspecialchars($item['jml_barang']) ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi_barang"><?= htmlspecialchars($item['deskripsi_barang']) ?></textarea>
                </div>

                <div class="form-actions">
                    <button class="btn-save" type="submit">Simpan Perubahan</button>
                    <a class="btn-cancel" href="view_barang.php">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
