<?php
include 'koneksi.php';
$pesan = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = 'user';

    $query_cek = "SELECT * FROM users WHERE username = '$username'";
    $cek_user = mysqli_query($conn, $query_cek);
    
    if (!$cek_user) {
        die("Kesalahan Database (Cek): " . mysqli_error($conn));
    }
    
    if (mysqli_num_rows($cek_user) > 0) {
        $pesan = "Username sudah terdaftar! Gunakan nama lain.";
    } else {
        $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href = 'login.php';</script>";
            exit;
        } else {
            $pesan = "Gagal mendaftar: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Portal Alumni</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .auth-card { background: #ffffff; padding: 40px 32px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.05); width: 100%; max-width: 400px; border: 1px solid #e2e8f0; }
        .brand-title { font-size: 24px; font-weight: 700; color: #0f172a; letter-spacing: -0.5px; margin-bottom: 6px; text-align: center; }
        .brand-subtitle { color: #64748b; font-size: 14px; margin-bottom: 28px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 6px; color: #334155; font-size: 13px; font-weight: 600; }
        .form-group input { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; transition: all 0.2s; color: #0f172a; }
        .form-group input:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
        .btn-primary { width: 100%; padding: 11px; background-color: #4f46e5; color: #ffffff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.15s ease; margin-top: 8px; }
        .btn-primary:hover { background-color: #4338ca; }
        .footer-link { margin-top: 24px; font-size: 13px; color: #64748b; text-align: center; }
        .footer-link a { color: #4f46e5; text-decoration: none; font-weight: 500; }
        .footer-link a:hover { text-decoration: underline; }
        .alert-box { background-color: #fef2f2; color: #ef4444; padding: 12px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; border: 1px solid #fca5a5; text-align: center; font-weight: 500; }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="brand-title">Daftar Akun</div>
    <div class="brand-subtitle">Buat akun untuk masuk ke sistem data alumni</div>
    <?php if($pesan != ""): ?><div class="alert-box"><?= $pesan; ?></div><?php endif; ?>
    <form method="POST" action="">
        <div class="form-group"><label>Username</label><input type="text" name="username" required placeholder="Buat username baru"></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required placeholder="Buat password aman"></div>
        <button type="submit" name="register" class="btn-primary">Daftar Sekarang</button>
    </form>
    <div class="footer-link">Sudah punya akun? <a href="login.php">Login di sini</a></div>
</div>
</body>
</html>