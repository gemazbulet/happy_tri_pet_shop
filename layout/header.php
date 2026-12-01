<?php
// Variabel yang diisi halaman pemanggil sebelum include header:
//   $judul = judul halaman
//   $base  = jalur ke folder utama ('' untuk root, '../' untuk subfolder)
$judul = $judul ?? 'Beranda';
$base  = $base  ?? '';
$flash = ambilFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Happy Tri Pet Shop</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
        .wrap { max-width: 960px; margin: 0 auto; padding: 0 16px; }
        .topbar { background: #2f6f4f; padding: 12px 0; }
        .topbar .wrap { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; }
        .brand { color: #fff; font-weight: bold; font-size: 1.2rem; text-decoration: none; }
        nav a { color: #fff; margin-left: 16px; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { padding-top: 24px; padding-bottom: 40px; }
        h1 { margin-top: 0; }
        .card { background: #fff; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px; border-bottom: 1px solid #e3e6ea; text-align: left; vertical-align: top; }
        th { background: #eef2f5; }
        .right { text-align: right; }
        .muted { color: #666; font-size: .9rem; }
        .btn { display: inline-block; padding: 7px 14px; border: 0; border-radius: 5px; color: #fff;
               background: #2f6f4f; text-decoration: none; cursor: pointer; font-size: .9rem; }
        .btn-edit { background: #e0a100; }
        .btn-danger { background: #c0392b; }
        .btn-gray { background: #6c757d; }
        .aksi { display: flex; gap: 6px; }
        label { display: block; margin: 14px 0 4px; font-weight: bold; }
        input[type=text], input[type=number], input[type=date], select, textarea {
            width: 100%; padding: 9px; border: 1px solid #bbb; border-radius: 5px; font-size: 1rem; }
        .item-row { display: grid; grid-template-columns: 3fr 1fr; gap: 10px; margin-bottom: 8px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; }
        .alert-sukses { background: #d4edda; color: #155724; }
        .alert-gagal  { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
<header class="topbar">
    <div class="wrap">
        <a class="brand" href="<?= $base ?>index.php">🐾 Happy Tri Pet Shop</a>
        <nav>
            <a href="<?= $base ?>index.php">Beranda</a>
            <a href="<?= $base ?>produk/index.php">Produk</a>
            <a href="<?= $base ?>pesanan/create.php">Buat Pesanan</a>
        </nav>
    </div>
</header>
<main class="wrap">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div>
<?php endif; ?>