<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Barang</title>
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
            background-color: #27ae60;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
        }
        
        .btn-save:hover {
            background-color: #229954;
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
            <h2>Tambah Barang Baru</h2>

            <form method="post" action="proses_simpan.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <div class="form-group">
                    <label>Kode Barang *</label>
                    <input type="text" name="kode_barang" placeholder="Contoh: BRG001" required>
                </div>

                <div class="form-group">
                    <label>Nama Barang *</label>
                    <input type="text" name="nama_barang" placeholder="Contoh: Monitor 24 Inch" required>
                </div>

                <div class="form-group">
                    <label>Jumlah *</label>
                    <input type="number" name="jml_barang" placeholder="Contoh: 10" min="0" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi_barang" placeholder="Masukkan deskripsi barang..."></textarea>
                </div>

                <div class="form-actions">
                    <button class="btn-save" type="submit">Simpan</button>
                    <a class="btn-cancel" href="view_barang.php">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
