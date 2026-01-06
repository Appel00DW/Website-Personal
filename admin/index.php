<?php
// ===== KODE KEAMANAN =====
require_once '../includes/koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login_admin.php");
    exit();
}
// =========================
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style-admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="admin-wrapper">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2 class="logo">AdminPanel</h2>
        </div>
       <nav class="sidebar-nav">
    <ul>
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="produk.php">Kelola Produk</a></li>
        <li><a href="voucher.php">Kelola Voucher</a></li>
        <li><a href="pesanan.php">Kelola Pesanan</a></li>
        <li ><a href="ulasan.php">Kelola Ulasan</a></li>
        <li><a href="tambah_admin.php">Tambah Admin</a></li>
        <li><a href="../logout.php?from=admin">Logout</a></li>
    </ul>
</nav>

    </aside>

    <main class="main-content">
        <header class="content-header">
            <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>!</h1>
        </header>
        
        <div class="content-body">
            <div class="card">
                <h3>Dashboard Utama</h3>
                <p>Ini adalah halaman dashboard admin. Silakan gunakan menu di samping untuk mengelola toko Anda.</p>
                <p>Anda bisa menambahkan ringkasan statistik toko di sini, seperti jumlah pesanan baru, total produk, atau jumlah pelanggan terdaftar.</p>
            </div>
            <div class="card">
                <h3>Statistik Cepat (Contoh)</h3>
                <div class="stats-grid">
                    <div class="stat-item">
                        <h4>Total Produk</h4>
                        <p>150</p>
                    </div>
                    <div class="stat-item">
                        <h4>Pesanan Baru</h4>
                        <p>12</p>
                    </div>
                    <div class="stat-item">
                        <h4>Total Pelanggan</h4>
                        <p>480</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>