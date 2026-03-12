<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Zen Core | Authenticator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <style>
        :root { 
            --classic-navy: #0A1931; 
            --modern-gray: #E8E8E8; 
            --pure-white: #FFFFFF; 
            --muted-blue: #B0C4DE;
        }
        body { 
            background-color: var(--modern-gray);
            height: 100vh; display: flex; align-items: center; justify-content: center; 
            font-family: 'Poppins', sans-serif; color: var(--classic-navy);
        }
        .login-card { 
            background: var(--pure-white); padding: 50px 40px; border-radius: 8px; 
            width: 400px; box-shadow: 20px 20px 60px rgba(0,0,0,0.05); 
            position: relative; border-top: 5px solid var(--classic-navy);
        }
        .form-control { 
            background: #f9f9f9; border: 1px solid #ddd; 
            color: var(--classic-navy); border-radius: 4px; padding: 12px 15px; margin-bottom: 20px; transition: 0.4s;
        }
        .form-control:focus { background: white; border-color: var(--classic-navy); box-shadow: none; }
        .btn-zen { 
            background: var(--classic-navy); color: white; width: 100%; border-radius: 4px; 
            font-weight: 600; padding: 12px; border: none; letter-spacing: 2px; transition: 0.3s;
            text-transform: uppercase; font-size: 13px;
        }
        .btn-zen:hover { background: #152a4a; transform: translateY(-2px); color: white; }
        .nav-tabs { border: none; margin-bottom: 30px; justify-content: center; }
        .nav-link { color: #aaa; border: none !important; font-weight: 600; font-size: 12px; letter-spacing: 2px; }
        .nav-link.active { background: transparent !important; color: var(--classic-navy) !important; border-bottom: 2px solid var(--classic-navy) !important; }
        
        .alert-custom {
            font-size: 11px; padding: 10px; border-radius: 4px; text-align: center; margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <h2 style="font-family: 'Playfair Display', serif; font-weight: 800; letter-spacing: 2px;">ZEN CORE</h2>
            <p style="color: var(--muted-blue); font-size: 10px; letter-spacing: 3px; text-transform: uppercase; font-weight: 600;">Security Portal</p>
        </div>

        <ul class="nav nav-tabs" id="authTab" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#login">MASUK</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#register">DAFTAR</button></li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="login">
                <form action="login_proses.php" method="POST">
                    <input type="text" name="username" class="form-control" placeholder="USERNAME" required>
                    <input type="password" name="password" class="form-control" placeholder="PASSWORD" required>
                    <button type="submit" class="btn-zen">Akses Sistem</button>
                </form>
            </div>

            <div class="tab-pane fade" id="register">
                <form action="register_proses.php" method="POST">
                    <input type="text" name="nama" class="form-control" placeholder="NAMA LENGKAP" required>
                    <input type="text" name="username" class="form-control" placeholder="USERNAME BARU" required>
                    <input type="password" name="password" class="form-control" placeholder="PASSWORD" required>
                    <button type="submit" class="btn-zen">Buat Akun</button>
                </form>
            </div>
        </div>

        <?php if(isset($_GET['pesan'])): ?>
            <div class="alert-custom <?php echo ($_GET['pesan'] == 'sukses') ? 'bg-light text-success' : 'bg-light text-danger'; ?>">
                <?php 
                    if($_GET['pesan'] == "gagal") echo "AKSES DITOLAK: USERNAME/PASSWORD SALAH";
                    if($_GET['pesan'] == "sukses") echo "SELAMAT! ANDA SUDAH TERDAFTAR. SILAKAN LOGIN.";
                ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>