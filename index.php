<?php
require_once __DIR__ . '/config/db.php';

// Ringkasan jumlah data (sekaligus menguji koneksi database)
$ringkasan = $pdo->query(
    "SELECT (SELECT COUNT(*) FROM PRODUK)    AS jml_produk,
            (SELECT COUNT(*) FROM PELANGGAN) AS jml_pelanggan,
            (SELECT COUNT(*) FROM PESANAN)   AS jml_pesanan"
)->fetch();

$judul = 'Beranda';
$base  = '';
require __DIR__ . '/layout/header.php';
?>

<h1>Sistem Manajemen Toko Online</h1>
<p class="muted">Proses bisnis utama: Pemesanan Produk</p>

<div class="grid">
    <div class="card"><h2><?= e($ringkasan['jml_produk']) ?></h2>Produk</div>
    <div class="card"><h2><?= e($ringkasan['jml_pelanggan']) ?></h2>Pelanggan</div>
    <div class="card"><h2><?= e($ringkasan['jml_pesanan']) ?></h2>Pesanan</div>
</div>

<div class="card">
    <h2>Menu</h2>
    <p>
        <a class="btn" href="produk/index.php">Kelola Produk (CRUD)</a>
        <a class="btn" href="pesanan/create.php">Buat Pesanan Baru</a>
    </p>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>