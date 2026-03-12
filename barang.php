<?php
session_start();
include 'config/koneksi.php';
if (!isset($_SESSION['status'])) { header("location:login.php"); exit(); }

// --- LOGIKA PHP (TIDAK DIUBAH SAMA SEKALI) ---

// Tambah Barang
if(isset($_POST['add'])){
    $n = $_POST['nama']; $h = $_POST['harga']; $s = $_POST['stok'];
    mysqli_query($conn, "INSERT INTO barang (nama_barang, harga, stok) VALUES ('$n', '$h', '$s')");
}

// Edit Barang (Update Stok & Data)
if(isset($_POST['update'])){
    $id = $_POST['id']; $n = $_POST['nama']; $h = $_POST['harga']; $s = $_POST['stok'];
    mysqli_query($conn, "UPDATE barang SET nama_barang='$n', harga='$h', stok='$s' WHERE id='$id'");
    header("location:barang.php");
}

// Hapus Barang
if(isset($_GET['del'])){
    $id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM barang WHERE id='$id'");
    header("location:barang.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Inventory | Zen Core</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- STYLE KLASIK MODERN (TIDAK LEBAY) --- */
        :root { 
            --classic-navy: #0A1931; /* Warna Utama Klasik */
            --modern-gray: #E8E8E8; /* Background */
            --pure-white: #FFFFFF; 
            --dark-charcoal: #333333;
            --muted-blue: #B0C4DE; /* Aksen */
        }
        
        body { 
            background-color: var(--modern-gray); 
            color: var(--dark-charcoal); 
            font-family: 'Poppins', sans-serif; /* Font Modern */
            padding: 50px 0;
        }

        /* Font Header Klasik */
        h2, h5 { font-family: 'Playfair Display', serif; color: var(--classic-navy); font-weight: 700; }

        /* Tombol Kembali Minimalis */
        .btn-back-dashboard {
            position: fixed; top: 20px; left: 20px; 
            background: transparent; color: var(--classic-navy); 
            text-decoration: none; font-size: 11px; 
            font-weight: 600; letter-spacing: 1px; z-index: 1001; 
            padding: 8px 15px; border: 1px solid var(--classic-navy);
            transition: 0.3s;
        }
        .btn-back-dashboard:hover {
            background: var(--classic-navy); color: white; transform: translateX(3px);
        }

        /* Card System (Clean & Elegan) */
        .card-neo { 
            background: var(--pure-white); padding: 40px; 
            border: 1px solid #eee; /* Tipis */
            box-shadow: 5px 5px 15px rgba(0,0,0,0.02); /* Sangat Halus */
            border-radius: 4px; /* Sedikit lengkung */
        }
        
        /* Label Form Minimalis */
        .label-tech { 
            font-size: 10px; color: #888; letter-spacing: 2px; 
            font-weight: 600; text-transform: uppercase; 
            margin-bottom: 8px; display: block; 
        }

        /* Form Input Modern */
        .form-control { 
            border-radius: 2px; padding: 10px 15px; 
            border: 1px solid #ddd; font-size: 14px;
            background: var(--pure-white);
            transition: 0.3s;
        }
        .form-control:focus {
            border-color: var(--muted-blue); box-shadow: 0 0 5px rgba(176, 196, 222, 0.4);
        }

        /* Tombol Zen Modern */
        .btn-zen { 
            background: var(--classic-navy); color: white; 
            border-radius: 2px; font-size: 12px; 
            font-weight: 600; letter-spacing: 1.5px; 
            padding: 12px 20px; text-transform: uppercase; 
            transition: 0.3s; border: none;
        }
        .btn-zen:hover { 
            background: var(--muted-blue); color: var(--classic-navy); 
        }

        /* Tabel Minimalis Modern */
        .table thead th { 
            font-size: 11px; text-transform: uppercase; 
            letter-spacing: 1px; color: #666; 
            border-bottom: 2px solid var(--muted-blue); 
            font-weight: 600; padding: 15px 10px;
        }
        .table tbody td {
            padding: 18px 10px; font-weight: 400;
            border-bottom: 1px solid #eee;
        }
        .table tbody tr:hover { background: rgba(176, 196, 222, 0.05); }

        /* Status Stok Minimalis */
        .badge-stock {
            background: var(--muted-blue); color: var(--classic-navy);
            border-radius: 2px; padding: 6px 10px;
            font-size: 10px; font-weight: 600;
        }

        /* Modal Style Klasik */
        .modal-content { border-radius: 4px; border: none; overflow: hidden; }
        .modal-header { background: var(--classic-navy); color: white; border-radius: 0; padding: 15px 25px; }
        .modal-header .modal-title { color: white; font-size: 16px; }
        .btn-close-white { filter: invert(1) grayscale(100%) brightness(200%); }
    </style>
</head>
<body>

    <a href="index.php" class="btn-back-dashboard">← CORE_SYSTEM</a>

    <div class="container-fluid" style="padding: 0 50px;">
        <header class="mb-5 text-center">
            <h2 class="fw-bold" style="letter-spacing: -0.5px; font-size: 38px;">Inventory Control Center</h2>
            <p class="text-muted" style="font-size: 13px; font-weight:400; letter-spacing:1px;">ZEN_CORE_DATABASE</p>
        </header>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-neo">
                    <h5>Tambah Menu Baru</h5>
                    <p class="text-muted mb-4" style="font-size: 12px;">Input data barang ke sistem database pusat.</p>
                    <form method="post">
                        <label class="label-tech">Nama Menu</label>
                        <input type="text" name="nama" class="form-control mb-3" placeholder="Contoh: Salmon Sushi" required>
                        <label class="label-tech">Harga Jual (Rp)</label>
                        <input type="number" name="harga" class="form-control mb-3" placeholder="150000" required>
                        <label class="label-tech">Jumlah Stok</label>
                        <input type="number" name="stok" class="form-control mb-4" placeholder="50" required>
                        <button type="submit" name="add" class="btn btn-zen w-100">SIMPAN DATA</button>
                    </form>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card-neo">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="m-0">Records Stok Aktif</h5>
                        <p class="text-muted m-0" style="font-size: 11px; letter-spacing:1px;">SYNC_SUCCESS</p>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Menu Identity</th>
                                    <th>Price Point</th>
                                    <th>Stock Level</th>
                                    <th>Aksi_Control</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $brg = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
                                while($row = mysqli_fetch_assoc($brg)): ?>
                                <tr>
                                    <td class="fw-bold"><?= $row['nama_barang'] ?></td>
                                    <td>Rp <?= number_format($row['harga']) ?></td>
                                    <td><span class="badge-stock"><?= $row['stok'] ?> UNIT</span></td>
                                    <td>
                                        <a href="#" class="text-decoration-none me-3" style="font-size: 11px; font-weight:600; color: var(--classic-navy);" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">EDIT</a>
                                        <a href="?del=<?= $row['id'] ?>" class="text-danger fw-bold text-decoration-none" style="font-size: 11px;" onclick="return confirm('Hapus record ini?')">DELETE</a>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">UPDATE_DATA: <?= $row['nama_barang'] ?></h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <form method="post">
                                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                    <label class="label-tech">Menu Name</label>
                                                    <input type="text" name="nama" class="form-control mb-3" value="<?= $row['nama_barang'] ?>" required>
                                                    <label class="label-tech">Price Point</label>
                                                    <input type="number" name="harga" class="form-control mb-3" value="<?= $row['harga'] ?>" required>
                                                    <label class="label-tech">Current Stock Level</label>
                                                    <input type="number" name="stok" class="form-control mb-4" value="<?= $row['stok'] ?>" required>
                                                    <button type="submit" name="update" class="btn btn-zen w-100">SAVE_CHANGES</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>