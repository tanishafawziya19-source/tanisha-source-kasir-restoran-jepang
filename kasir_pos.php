<?php
session_start();
include 'config/koneksi.php';

// Inisialisasi Keranjang
if (!isset($_SESSION['keranjang'])) { $_SESSION['keranjang'] = []; }

// Data Barang
$barang_query = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");

// Hitung Total Belanja
$total_belanja = 0;
foreach($_SESSION['keranjang'] as $item) {
    $total_belanja += $item['subtotal'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Zen POS | Terminal System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --neo-red: #FF0032; 
            --concrete: #F2F2F2; 
            --charcoal: #1A1A1A;
        }
        body { 
            background-color: var(--concrete); 
            color: var(--charcoal); 
            font-family: 'Space Grotesk', sans-serif; 
            padding: 40px;
            /* Grid Pattern dari Index */
            background-image: linear-gradient(rgba(0,0,0,0.03) 1px, transparent 1px), 
                              linear-gradient(90deg, rgba(0,0,0,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* TOMBOL KEMBALI KE DASHBOARD */
        .btn-back-dashboard {
            position: fixed;
            top: 20px;
            left: 20px;
            background: var(--charcoal);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            z-index: 1001;
            transition: 0.3s;
            border-left: 3px solid var(--neo-red);
        }
        .btn-back-dashboard:hover {
            background: var(--neo-red);
            color: white;
            transform: translateX(5px);
        }

        .glass-card { 
            background: white; 
            border: none;
            box-shadow: 15px 15px 40px rgba(0,0,0,0.03);
            padding: 30px; 
            position: relative; 
            border-radius: 0;
        }
        .glass-card::before { 
            content: ""; 
            position: absolute; 
            top: 0; left: 0; 
            width: 4px; height: 25px; 
            background: var(--neo-red); 
        }
        .label-tech { 
            font-size: 10px; 
            color: #BBB; 
            letter-spacing: 3px; 
            font-weight: 800; 
            text-transform: uppercase; 
            margin-bottom: 15px; 
            display: block; 
        }
        input, select, textarea { 
            background: #fff !important; 
            border: 1px solid #ddd !important; 
            color: var(--charcoal) !important; 
            border-radius: 0 !important; 
            padding: 12px !important;
        }
        .btn-neo { 
            background: var(--charcoal); 
            color: white; 
            border: none; 
            font-weight: 700; 
            letter-spacing: 2px; 
            padding: 18px; 
            width: 100%; 
            transition: 0.3s; 
            text-transform: uppercase; 
            font-size: 12px;
        }
        .btn-neo:hover { background: var(--neo-red); color: white; transform: translateX(5px); }
        .table-custom { color: #555; }
        .table-custom th { color: var(--charcoal); border-bottom: 2px solid var(--neo-red); text-transform: uppercase; font-size: 11px; letter-spacing: 1px; }
        .text-white { color: var(--charcoal) !important; font-weight: 600; }
    </style>
</head>
<body>

    <a href="index.php" class="btn-back-dashboard">← RETURN_TO_CORE</a>

    <div class="container-fluid" style="margin-top: 40px;">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="glass-card mb-4">
                    <span class="label-tech">Product_Selection</span>
                    <form action="keranjang_aksi.php" method="post" class="row g-3">
                        <div class="col-md-8">
                            <select name="id_barang" class="form-select" required>
                                <option value="">-- Pilih Barang dari Database --</option>
                                <?php while($row = mysqli_fetch_assoc($barang_query)): ?>
                                <option value="<?= $row['id'] ?>"><?= $row['nama_barang'] ?> (Rp <?= number_format($row['harga']) ?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="number" name="qty" value="1" min="1" class="form-control" placeholder="Qty">
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" name="tambah" class="btn-neo">📥 Add to Terminal</button>
                        </div>
                    </form>
                </div>

                <div class="glass-card">
                    <span class="label-tech">Active_Order_List</span>
                    <div class="table-responsive">
                        <table class="table table-custom mt-3">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($_SESSION['keranjang'])): ?>
                                    <?php foreach($_SESSION['keranjang'] as $key => $val): ?>
                                    <tr>
                                        <td class="text-white"><?= $val['nama'] ?></td>
                                        <td><?= $val['qty'] ?></td>
                                        <td><?= number_format($val['harga']) ?></td>
                                        <td>Rp <?= number_format($val['subtotal']) ?></td>
                                        <td><a href="keranjang_aksi.php?hapus=<?= $key ?>" class="text-danger text-decoration-none fw-bold">Hapus</a></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center py-5 text-muted">Keranjang masih kosong...</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="glass-card" style="border-top: 5px solid var(--neo-red);">
                    <span class="label-tech">Checkout_Finalization</span>
                    <h2 class="text-danger fw-700" style="font-size: 36px; letter-spacing: -1px;">TOTAL: Rp <?= number_format($total_belanja) ?></h2>
                    
                    <form action="proses_transaksi.php" method="post" class="mt-4">
                        <input type="hidden" name="total_bayar" value="<?= $total_belanja ?>">
                        
                        <div class="mb-3">
                            <label class="label-tech">Customer Identification</label>
                            <input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama Pelanggan" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="label-tech">Communication_Line (Telp)</label>
                            <input type="text" name="telepon" class="form-control" placeholder="Nomor Telepon" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="label-tech">Gender</label>
                                <select name="jenis_kelamin" class="form-select">
                                    <option value="L">Male</option>
                                    <option value="P">Female</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="label-tech">Payment_Method</label>
                                <select name="metode_pembayaran" class="form-select" required>
                                    <option value="Tunai">💰 TUNAI (CASH)</option>
                                    <option value="QRIS">📱 QRIS / E-WALLET</option>
                                    <option value="Transfer Bank">🏦 TRANSFER BANK</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="label-tech">Shipping_Address</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat Lengkap..."></textarea>
                        </div>

                        <button type="submit" class="btn-neo">⚡ EXECUTE TRANSACTION</button>
                        <a href="index.php" class="btn btn-outline-secondary w-100 mt-3 rounded-0 border-0" style="font-size: 10px; letter-spacing: 2px;">CANCEL & BACK TO DASHBOARD</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>