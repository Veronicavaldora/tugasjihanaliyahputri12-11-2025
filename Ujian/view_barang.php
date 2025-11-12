<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include "koneksi.php";

$result = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");


$flash = null;
if (isset($_SESSION['msg'])) {
    $flash = $_SESSION['msg'];
    unset($_SESSION['msg']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Barang</title>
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
        }
        
        .navbar-brand {
            color: white !important;
            font-weight: bold;
            font-size: 20px;
        }
        
        .btn-tambah {
            background-color: #27ae60;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }
        
        .btn-tambah:hover {
            background-color: #229954;
            color: white;
        }
        
        .container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 0 15px;
        }
        
        .header {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .header h2 {
            margin: 0;
            color: #2c3e50;
            font-size: 24px;
        }
        
        .search-section {
            background: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .search-section input {
            width: 100%;
            max-width: 300px;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .search-section input:focus {
            outline: none;
            border-color: #2c3e50;
            box-shadow: 0 0 5px rgba(44,62,80,0.2);
        }
        
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .table-wrapper {
            background: white;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }
        
        table thead {
            background-color: #2c3e50;
        }
        
        table th {
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            font-size: 14px;
        }
        
        table th:nth-child(2),
        table th:nth-child(3),
        table th:nth-child(5) {
            text-align: center;
        }
        
        table tbody tr {
            border-bottom: 1px solid #eee;
        }
        
        table tbody tr:hover {
            background-color: #fafafa;
        }
        
        table td {
            padding: 12px;
            font-size: 14px;
            color: #333;
        }
        
        table td:nth-child(2),
        table td:nth-child(3),
        table td:nth-child(5) {
            text-align: center;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
        }
        
        .btn-edit {
            background-color: #3498db;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .btn-edit:hover {
            background-color: #2980b9;
            color: white;
            text-decoration: none;
        }
        
        .btn-delete {
            background-color: #e74c3c;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .btn-delete:hover {
            background-color: #c0392b;
        }
        
        .empty-message {
            padding: 40px 20px;
            text-align: center;
            color: #999;
        }
        
        @media (max-width: 768px) {
            .header h2 {
                font-size: 18px;
            }
            
            table th, table td {
                padding: 8px;
                font-size: 12px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 4px;
            }
            
            .btn-edit, .btn-delete {
                padding: 4px 8px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container-fluid">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span class="navbar-brand">Gudang</span>
                <a href="tambah_barang.php" class="btn-tambah">+ Tambah Barang</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="header">
            <h2>Daftar Barang</h2>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type'] ?? 'info') ?>">
                <?= htmlspecialchars($flash['text']) ?>
                <button type="button" style="float: right; background: none; border: none; color: inherit; font-size: 18px; cursor: pointer;" onclick="this.parentElement.style.display='none';">&times;</button>
            </div>
        <?php endif; ?>

        <div class="search-section">
            <input id="searchBox" type="text" placeholder="Cari kode, nama, atau deskripsi...">
        </div>

        <div class="table-wrapper">
            <table id="barangTable">
                <thead>
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $count = 0;
                while ($row = mysqli_fetch_assoc($result)) { 
                    $count++;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['kode_barang']) ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td><?= htmlspecialchars($row['jml_barang']) ?></td>
                        <td><?= htmlspecialchars(substr($row['deskripsi_barang'], 0, 40)) ?><?= strlen($row['deskripsi_barang']) > 40 ? '...' : '' ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit_barang.php?kode_barang=<?= urlencode($row['kode_barang']) ?>" class="btn-edit">Edit</a>
                                <form method="post" action="hapus_barang.php" class="delete-form" style="display: inline;">
                                    <input type="hidden" name="kode_barang" value="<?= htmlspecialchars($row['kode_barang']) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <?php if ($count === 0): ?>
                <div class="empty-message">
                    Belum ada data barang. <a href="tambah_barang.php" style="color: #3498db; text-decoration: none; font-weight: bold;">Tambah sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('searchBox').addEventListener('input', function(e){
            const q = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#barangTable tbody tr');
            rows.forEach(r => {
                const text = r.textContent.toLowerCase();
                r.style.display = text.indexOf(q) > -1 ? '' : 'none';
            });
        });

        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(ev){
                const name = this.closest('tr').querySelector('td:nth-child(2)').textContent.trim();
                if (!confirm('Yakin ingin menghapus "' + name + '" ?')) {
                    ev.preventDefault();
                }
            });
        });
    </script>
</body>
</html>
