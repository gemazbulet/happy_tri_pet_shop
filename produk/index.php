<?php
require_once __DIR__ . '/../config/db.php';

// JOIN ke KATEGORI supaya yang tampil nama kategori, bukan kode kategoriID
$sql = "SELECT p.produkID, p.nama_produk, k.nama_kategori, p.deskripsi, p.harga
        FROM PRODUK p
        JOIN KATEGORI k ON p.kategoriID = k.kategoriID
        ORDER BY p.produkID";
$daftarProduk = $pdo->query($sql)->fetchAll();

$judul = 'Daftar Produk';
$base  = '../';
require __DIR__ . '/../layout/header.php';
?>

<h1>Daftar Produk</h1>
<p><a class="btn" href="create.php">+ Tambah Produk</a></p>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th class="right">Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($daftarProduk)): ?>
        <tr><td colspan="6">Belum ada data produk.</td></tr>
    <?php else: ?>
        <?php foreach ($daftarProduk as $p): ?>
        <tr>
            <td><?= e($p['produkid']) ?></td>
            <td><?= e($p['nama_produk']) ?></td>
            <td><?= e($p['nama_kategori']) ?></td>
            <td><?= e($p['deskripsi'] ?? '-') ?></td>
            <td class="right"><?= rupiah($p['harga']) ?></td>
            <td>
                <div class="aksi">
                    <a class="btn btn-edit" href="edit.php?id=<?= urlencode($p['produkid']) ?>">Edit</a>

                    <!-- Hapus memakai form POST + konfirmasi JavaScript confirm() -->
                    <form action="delete.php" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                        <input type="hidden" name="produkID" value="<?= e($p['produkid']) ?>">
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layout/footer.php'; ?>