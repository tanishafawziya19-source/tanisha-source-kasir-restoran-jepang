<?php
session_start();
include 'config/koneksi.php';

// 1. Ambil data lama berdasarkan ID
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'");
$b = mysqli_fetch_assoc($data);

// 2. Logika Update saat tombol Simpan diklik
if (isset($_POST['update'])) {
    $nama  = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $query = mysqli_query($conn, "UPDATE barang SET nama_barang='$nama', harga='$harga', stok='$stok' WHERE id='$id'");

    if ($query) {
        echo "<script>alert('Menu berhasil diperbarui!'); window.location='index.php';</script>";
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Protocol | Zen System</title>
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
            /* Background Grid Pattern */
            background-image: radial-gradient(rgba(0,0,0,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
        }

        /* ANIMASI MASUK */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(30px) scale(0.9); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .edit-container {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 40px;
            position: relative;
            animation: slideIn 0.6s cubic-bezier(0.23, 1, 0.32, 1) both;
            box-shadow: 30px 30px 80px rgba(0,0,0,0.05);
            border-left: 8px solid var(--charcoal);
        }

        .edit-container::before {
            content: "EDIT_MODE";
            position: absolute;
            top: -25px;
            left: 0;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 5px;
            color: var(--neo-red);
        }

        .header-section h2 {
            font-weight: 700;
            letter-spacing: -2px;
            font-size: 32px;
            margin-bottom: 5px;
        }

        .form-label {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #BBB;
            margin-bottom: 10px;
        }

        .form-control {
            border-radius: 0;
            border: 2px solid #EEE;
            padding: 12px 15px;
            font-weight: 600;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--neo-red);
            box-shadow: none;
            background: #FFFBFB;
        }

        /* BUTTON ANIMATION */
        .btn-update {
            background: var(--charcoal);
            color: white;
            border: none;
            padding: 18px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 4px;
            width: 100%;
            margin-top: 20px;
            transition: 0.4s;
            position: relative;
            overflow: hidden;
        }

        .btn-update:hover {
            background: var(--neo-red);
            color: white;
            transform: translateX(5px);
        }

        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #999;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-cancel:hover { color: var(--neo-red); }

        /* DEKORASI TEKNIS */
        .tech-bracket {
            position: absolute;
            bottom: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            border-bottom: 2px solid #EEE;
            border-right: 2px solid #EEE;
        }
    </style>
</head>
<body>

    <div class="edit-container">
        <div class="header-section mb-4">
            <h2>UPDATE_<br><span style="color:var(--neo-red)">MENU.</span></h2>
            <p class="text-muted small">ID_REFERENCE: #<?php echo $id; ?></p>
        </div>

        <form action="" method="POST">
            <div class="mb-4">
                <label class="form-label">Item Designation</label>
                <input type="text" name="nama_barang" class="form-control" value="<?php echo $b['nama_barang']; ?>" required>
            </div>

            <div class="row">
                <div class="col-6 mb-4">
                    <label class="form-label">Unit Value (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="<?php echo $b['harga']; ?>" required>
                </div>
                <div class="col-6 mb-4">
                    <label class="form-label">Stock Qty</label>
                    <input type="number" name="stok" class="form-control" value="<?php echo $b['stok']; ?>" required>
                </div>
            </div>

            <div style="height: 1px; background: #EEE; width: 100%; margin: 10px 0;"></div>

            <button type="submit" name="update" class="btn-update">Commit Changes</button>
            <a href="index.php" class="btn-cancel">Return to Terminal</a>
        </form>

        <div class="tech-bracket"></div>
    </div>

</body>
</html>