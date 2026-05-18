<?php
session_start();

// Proteksi halaman: Hanya Admin yang boleh mengubah data alumni
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

// Pastikan ada ID alumni yang dikirim lewat URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_alumni = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data alumni yang akan diedit berdasarkan id_alumni
$query_get = "SELECT * FROM alumni WHERE id_alumni = '$id_alumni'";
$result_get = mysqli_query($conn, $query_get);

if (mysqli_num_rows($result_get) === 0) {
    echo "<script>
            alert('Data alumni tidak ditemukan!');
            window.location.href = 'index.php';
          </script>";
    exit;
}

$alumni = mysqli_fetch_assoc($result_get);

// Memproses pembaruan data ketika tombol Simpan Perubahan ditekan
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $angkatan = mysqli_real_escape_string($conn, $_POST['angkatan']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);

    // UPDATE QUERY - Dibuat bersih dan aman tanpa merusak struktur foreign key user_id
    $query_update = "UPDATE alumni SET 
                        nama = '$nama', 
                        angkatan = '$angkatan', 
                        jurusan = '$jurusan' 
                     WHERE id_alumni = '$id_alumni'";
    
    if (mysqli_query($conn, $query_update)) {
        echo "<script>
                alert('Data alumni berhasil diperbarui!');
                window.location.href = 'index.php';
              </script>";
        exit;
    } else {
        // Jika gagal, baris ini akan langsung berteriak memberi tahu eror MySQL-nya apa
        echo "<script>
                alert('Gagal memperbarui data database! Eror: " . mysqli_escape_string($conn, mysqli_error($conn)) . "');
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alumni</title>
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
    <h2>Edit Data Alumni</h2>
    <p>Ubah biodata kelulusan alumni yang terpilih.</p>

    <form method="POST" action="">
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($alumni['nama']); ?>" placeholder="Masukkan nama alumni" required>
        </div>

        <div class="form-group">
            <label for="angkatan">Tahun Lulus (Angkatan)</label>
            <input type="number" id="angkatan" name="angkatan" min="1900" max="2100" value="<?= htmlspecialchars($alumni['angkatan']); ?>" placeholder="Contoh: 2026" required>
        </div>

        <div class="form-group">
            <label for="jurusan">Jurusan</label>
            <select id="jurusan" name="jurusan" required>
                <option value="Rekayasa Perangkat Lunak" <?= ($alumni['jurusan'] === 'Rekayasa Perangkat Lunak') ? 'selected' : ''; ?>>Rekayasa Perangkat Lunak (RPL)</option>
                <option value="Animasi" <?= ($alumni['jurusan'] === 'Animasi') ? 'selected' : ''; ?>>Animasi</option>
                <option value="TKJ" <?= ($alumni['jurusan'] === 'TKJ') ? 'selected' : ''; ?>>TKJ (Teknik Komputer & Jaringan)</option>
                <option value="TJAT" <?= ($alumni['jurusan'] === 'TJAT') ? 'selected' : ''; ?>>TJAT (Teknik Jaringan Akses Telekomunikasi)</option>
            </select>
        </div>

        <div class="btn-group">
            <a href="index.php" class="btn btn-cancel">Batal</a>
            <button type="submit" name="update" class="btn btn-submit">Simpan Perubahan</button>
        </div>
    </form>
</div>

</body>
</html>