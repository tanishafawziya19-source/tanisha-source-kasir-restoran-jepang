<?php
session_start();
include 'config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['status']) || $_SESSION['level'] != 'admin') { 
    header("location:index.php?pesan=bukan_admin"); 
    exit(); 
}

// Logika Simpan Data
if (isset($_POST['simpan'])) {
    $kode  = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama  = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
    $sup   = $_POST['supplier_id'];

    // --- PROSES CEK DUPLIKASI AGAR TIDAK ERROR FATAL ---
    $cek_kode = mysqli_query($conn, "SELECT kode_barang FROM barang WHERE kode_barang = '$kode'");
    if (mysqli_num_rows($cek_kode) > 0) {
        echo "<script>alert('Gagal! Kode Barang $kode sudah ada di database. Gunakan kode lain.'); window.history.back();</script>";
    } else {
        // Jika kode aman, baru jalankan insert
        $query = mysqli_query($conn, "INSERT INTO barang (kode_barang, nama_barang, harga, stok, supplier_id) VALUES ('$kode', '$nama', '$harga', '$stok', '$sup')");

        if ($query) {
            echo "<script>alert('Menu baru berhasil didaftarkan!'); window.location='barang.php';</script>";
        } else {
            echo "Gagal simpan: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Menu | Zen System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --neo-red: #FF0032; 
            --charcoal: #1A1A1A; 
            --concrete: #F2F2F2;
        }
        
        body { 
            background-color: var(--concrete); 
            font-family: 'Space Grotesk', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-image: radial-gradient(rgba(0,0,0,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
        }

        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.95); letter-spacing: 10px; }
            to { opacity: 1; transform: scale(1); letter-spacing: normal; }
        }

        .add-container {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 45px;
            position: relative;
            animation: fadeInScale 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 40px 40px 90px rgba(0,0,0,0.06);
            border-right: 8px solid var(--charcoal);
        }

        .add-container::before {
            content: "REGISTRATION_UNIT";
            position: absolute;
            top: -25px;
            right: 0;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 4px;
            color: var(--neo-red);
        }

        .header-section h2 {
            font-weight: 700;
            letter-spacing: -2px;
            font-size: 34px;
            margin-bottom: 5px;
            line-height: 1;
        }

        .form-label {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #AAA;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 0;
            border: 2px solid #F0F0F0;
            padding: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--neo-red);
            box-shadow: none;
            background: #FFFBFB;
        }

        .btn-save {
            background: var(--charcoal);
            color: white;
            border: none;
            padding: 20px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 4px;
            width: 100%;
            margin-top: 25px;
            transition: 0.4s;
        }

        .btn-save:hover {
            background: var(--neo-red);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 0, 50, 0.2);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #999;
            text-decoration: none;
        }

        .btn-back:hover { color: var(--neo-red); }

        .corner-accent {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 15px;
            height: 15px;
            border-top: 2px solid var(--neo-red);
            border-left: 2px solid var(--neo-red);
        }
    </style>
</head>
<body>

    <div class="add-container">
        <div class="corner-accent"></div>
        
        <div class="header-section mb-5">
            <h2>NEW_<br><span style="color:var(--neo-red)">ENTRY.</span></h2>
            <p class="text-muted small">DATABASE_INDEXING: READY</p>
        </div>

        <form action="" method="POST">
            <div class="mb-4">
                <label class="form-label">System Code</label>
                <input type="text" name="kode_barang" class="form-control" placeholder="e.g. BRG-001" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Item Label</label>
                <input type="text" name="nama_barang" class="form-control" placeholder="e.g. Premium Ramen" required>
            </div>

            <div class="row">
                <div class="col-6 mb-4">
                    <label class="form-label">Pricing (Rp)</label>
                    <input type="number" name="harga" class="form-control" placeholder="0" required>
                </div>
                <div class="col-6 mb-4">
                    <label class="form-label">Initial Stock</label>
                    <input type="number" name="stok" class="form-control" placeholder="0" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Supplier ID</label>
                <input type="number" name="supplier_id" class="form-control" placeholder="e.g. 1" required>
            </div>

            <div style="height: 1px; background: #F0F0F0; width: 100%; margin: 15px 0;"></div>

            <button type="submit" name="simpan" class="btn-save">Deploy Item</button>
            <a href="barang.php" class="btn-back">Cancel Registration</a>
        </form>
    </div>

</body>
</html>