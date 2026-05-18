<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil data untuk pencarian & filter jika ada
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$jurusan_filter = isset($_GET['jurusan']) ? mysqli_real_escape_string($conn, $_GET['jurusan']) : '';

// Bangun query kueri data alumni secara fleksibel
$query_str = "SELECT * FROM alumni WHERE 1=1";
if (!empty($search)) {
    $query_str .= " AND (nama LIKE '%$search%' OR angkatan LIKE '%$search%')";
}
if (!empty($jurusan_filter)) {
    $query_str .= " AND jurusan = '$jurusan_filter'";
}
$query_str .= " ORDER BY id_alumni DESC";
$result = mysqli_query($conn, $query_str);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Portal Alumni</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; padding: 40px 20px; min-height: 100vh; }
        .container { max-width: 1100px; margin: 0 auto; }
        
        /* Navbar / Header */
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; padding-bottom: 20px; border-bottom: 1px solid #e2e8f0; }
        .header h1 { font-size: 24px; font-weight: 700; color: #0f172a; letter-spacing: -0.5px; }
        .header p { font-size: 14px; color: #64748b; margin-top: 2px; }
        
        /* Navigasi Kanan */
        .user-nav { display: flex; align-items: center; gap: 16px; }
        .user-info { font-size: 14px; font-weight: 500; color: #334155; }
        .btn-logout { padding: 8px 14px; font-size: 13px; font-weight: 600; color: #ef4444; background: #fef2f2; border: 1px solid #fca5a5; border-radius: 6px; text-decoration: none; transition: all 0.2s; }
        .btn-logout:hover { background: #fee2e2; }

        /* Toolbar (Cari, Filter, Tambah) */
        .toolbar { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
        .search-filter-box { display: flex; gap: 12px; flex: 1; max-width: 600px; }
        .input-control { padding: 9px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; background: #fff; transition: all 0.2s; color: #0f172a; }
        .input-control:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
        .btn-search { padding: 9px 16px; background: #0f172a; color: #fff; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; }
        .btn-add { padding: 9px 16px; background: #4f46e5; color: #fff; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; transition: background 0.15s; }
        .btn-add:hover { background: #4338ca; }

        /* Komponen Tabel Premium */
        .table-card { background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        th { background: #f1f5f9; padding: 14px 20px; font-weight: 600; color: #475569; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; color: #334155; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: #f8fafc; }

        /* Badge Jurusan */
        .badge { display: inline-block; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 500; background: #f1f5f9; color: #475569; }

        /* Tombol Aksi Kolom */
        .actions { display: flex; gap: 8px; }
        .btn-edit { color: #4f46e5; font-weight: 600; text-decoration: none; font-size: 13px; }
        .btn-edit:hover { color: #312e81; text-decoration: underline; }
        .btn-delete { color: #ef4444; font-weight: 600; text-decoration: none; font-size: 13px; }
        .btn-delete:hover { color: #991b1b; text-decoration: underline; }
        
        .empty-state { text-align: center; padding: 40px; color: #64748b; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1>Data Alumni</h1>
            <p>Manajemen data kelulusan siswa secara terpusat</p>
        </div>
        <div class="user-nav">
            <span class="user-info">Halo, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong> (<?= ucfirst($_SESSION['role']); ?>)</span>
            <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">Keluar</a>
        </div>
    </div>

    <div class="toolbar">
        <form method="GET" action="" class="search-filter-box">
            <input type="text" name="search" class="input-control" style="flex: 2;" value="<?= htmlspecialchars($search); ?>" placeholder="Cari nama atau angkatan...">
            <select name="jurusan" class="input-control" style="flex: 1;">
                <option value="">Semua Jurusan</option>
                <option value="Rekayasa Perangkat Lunak" <?= $jurusan_filter === 'Rekayasa Perangkat Lunak' ? 'selected' : ''; ?>>RPL</option>
                <option value="Animasi" <?= $jurusan_filter === 'Animasi' ? 'selected' : ''; ?>>Animasi</option>
                <option value="TKJ" <?= $jurusan_filter === 'TKJ' ? 'selected' : ''; ?>>TKJ</option>
                <option value="TJAT" <?= $jurusan_filter === 'TJAT' ? 'selected' : ''; ?>>TJAT</option>
            </select>
            <button type="submit" class="btn-search">Filter</button>
        </form>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="tambah.php" class="btn-add">+ Tambah Alumni</a>
        <?php endif; ?>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th style="width: 60px; text-align: center;">No</th>
                    <th>Nama Lengkap</th>
                    <th>Angkatan</th>
                    <th>Jurusan</th>
                    <?php if ($_SESSION['role'] === 'admin'): ?><th style="width: 120px;">Aksi</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td style="text-align: center; color: #94a3b8;"><?= $no++; ?></td>
                            <td style="font-weight: 600; color: #0f172a;"><?= htmlspecialchars($row['nama']); ?></td>
                            <td>Tahun <?= htmlspecialchars($row['angkatan']); ?></td>
                            <td><span class="badge"><?= htmlspecialchars($row['jurusan']); ?></span></td>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <td>
                                    <div class="actions">
                                        <a href="edit.php?id=<?= $row['id_alumni']; ?>" class="btn-edit">Edit</a>
                                        <a href="hapus.php?id=<?= $row['id_alumni']; ?>" class="btn-delete" onclick="return confirm('Hapus data alumni ini?')">Hapus</a>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= $_SESSION['role'] === 'admin' ? 5 : 4; ?>" class="empty-state">
                            Tidak ada data alumni yang cocok dengan kriteria pencarian.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>