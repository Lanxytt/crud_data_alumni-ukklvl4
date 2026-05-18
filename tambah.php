<?php
session_start();

// Proteksi halaman: Hanya Admin yang boleh menambah data alumni
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

// Memproses data ketika tombol Simpan Data ditekan
if (isset($_POST['submit'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $angkatan = mysqli_real_escape_string($conn, $_POST['angkatan']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);

    /* SOLUSI FIX: Ambil 'user_id' dari session milik admin yang sedang login saat ini.
      Pastikan di file login.php kamu, kamu sudah menyimpan ID user ke dalam $_SESSION['user_id'].
    */
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    } else {
        // Jika di session belum ada user_id, kita beri nilai default angka (misal: 1) agar database tidak menolak
        $user_id = 1; 
    }

    // Masukkan variabel $user_id ke dalam query INSERT
    $query = "INSERT INTO alumni (user_id, nama, angkatan, jurusan) 
              VALUES ('$user_id', '$nama', '$angkatan', '$jurusan')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data alumni berhasil ditambahkan!');
                window.location.href = 'index.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Gagal menambah data! Eror MySQL: " . mysqli_escape_string($conn, mysqli_error($conn)) . "');
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Alumni</title>
    <style>
        /* Modern & Minimalist Reset */
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; 
        }

        body { 
            background-color: #f8fafc; 
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-card {
            background: #ffffff;
            width: 100%;
            max-width: 500px;
            padding: 32px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.05);
        }

        .form-card h2 {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .form-card p {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
            background-color: #ffffff;
            color: #1e293b;
        }

        .form-group input:focus, .form-group select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 8px;
        }

        .btn {
            flex: 1;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: all 0.15s;
        }

        .btn-submit {
            background-color: #0f172a;
            color: #ffffff;
            border: none;
        }

        .btn-submit:hover {
            background-color: #1e293b;
        }

        .btn-cancel {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .btn-cancel:hover {
            background-color: #e2e8f0;
        }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Tambah Data Alumni</h2>
    <p>Masukkan biodata kelulusan alumni baru ke dalam sistem.</p>

    <form method="POST" action="">
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama alumni" required>
        </div>

        <div class="form-group">
            <label for="angkatan">Tahun Lulus (Angkatan)</label>
            <input type="number" id="angkatan" name="angkatan" min="1900" max="2100" placeholder="Contoh: 2026" required>
        </div>

        <div class="form-group">
            <label for="jurusan">Jurusan</label>
            <select id="jurusan" name="jurusan" required>
                <option value="" disabled selected>-- Pilih Jurusan --</option>
                <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak (RPL)</option>
                <option value="Animasi">Animasi</option>
                <option value="TKJ">TKJ (Teknik Komputer & Jaringan)</option>
                <option value="TJAT">TJAT (Teknik Jaringan Akses Telekomunikasi)</option>
            </select>
        </div>

        <div class="btn-group">
            <a href="index.php" class="btn btn-cancel">Batal</a>
            <button type="submit" name="submit" class="btn btn-submit">Simpan Data</button>
        </div>
    </form>
</div>

</body>
</html>