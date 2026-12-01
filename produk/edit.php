<?php
require_once __DIR__ . '/../config/db.php';

// 1. Ambil data lama berdasarkan ?id=PR01
$produkID = trim($_GET['id'] ?? '');

$stmt = $pdo->prepare(
    "SELECT produkID, kategoriID, nama_produk, deskripsi, harga
     FROM PRODUK WHERE produkID = :id"
);
$stmt->execute([':id' => $produkID]);
$produk = $stmt->fetch();

if (!$produk) {
    setFlash('gagal', 'Produk tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$kategori = $pdo->query("SELECT kategoriID, nama_kategori FROM KATEGORI ORDER BY nama_kategori")->fetchAll();

$errors = [];
// Isi awal form = data lama dari database
$input = [
    'kategoriID'  => $produk['kategoriid'],
    'nama_produk' => $produk['nama_produk'],
    'deskripsi'   => $produk['deskripsi'] ?? '',
    'harga'       => $produk['harga'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 2. Ambil input baru
    foreach ($input as $kolom => $nilai) {
        $input[$kolom] = trim($_POST[$kolom] ?? '');
    }

    // 3. Validasi (sama seperti create.php)
    if (!in_array($input['kategoriID'], array_column($kategori, 'kategoriid'), true)) {
        $errors[] = 'Kategori wajib dipilih.';
    }
    if ($input['nama_produk'] === '') {
        $errors[] = 'Nama produk wajib diisi.';
    } elseif (strlen($input['nama_produk']) > 100) {
        $errors[] = 'Nama produk maksimal 100 karakter.';
    }
    if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $input['harga']) || (float) $input['harga'] <= 0) {
        $errors[] = 'Harga harus berupa angka lebih dari 0 (maksimal 2 angka desimal).';
    }

    // 4. Simpan perubahan
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                "UPDATE PRODUK
                 SET kategoriID = :kategori, nama_produk = :nama, deskripsi = :deskripsi, harga = :harga
                 WHERE produkID = :id"
            );
            $stmt->execute([
                ':kategori'  => $input['kategoriID'],
                ':nama'      => $input['nama_produk'],
                ':deskripsi' => ($input['deskripsi'] === '' ? null : $input['deskripsi']),
                ':harga'     => $input['harga'],
                ':id'        => $produkID,
            ]);

            setFlash('sukses', "Produk $produkID berhasil diperbarui.");
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $errors[] = 'Gagal memperbarui produk. Silakan coba lagi.';
        }
    }
}

$judul = 'Edit Produk';
$base  = '../';
require __DIR__ . '/../layout/header.php';
?>

<h1>Edit Produk <?= e($produkID) ?></h1>

<?php if ($errors): ?>
    <div class="alert alert-gagal">
        <ul style="margin:0; padding-left:18px;">
            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <form method="POST" action="edit.php?id=<?= urlencode($produkID) ?>">
        <label for="kategoriID">Kategori</label>
        <select name="kategoriID" id="kategoriID" required>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= e($k['kategoriid']) ?>"
                    <?= $input['kategoriID'] === $k['kategoriid'] ? 'selected' : '' ?>>
                    <?= e($k['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="nama_produk">Nama Produk</label>
        <input type="text" name="nama_produk" id="nama_produk" maxlength="100"
               value="<?= e($input['nama_produk']) ?>" required>

        <label for="deskripsi">Deskripsi (opsional)</label>
        <textarea name="deskripsi" id="deskripsi" rows="3"><?= e($input['deskripsi']) ?></textarea>

        <label for="harga">Harga (Rp)</label>
        <input type="number" name="harga" id="harga" min="0.01" step="0.01"
               value="<?= e($input['harga']) ?>" required>

        <p>
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a class="btn btn-gray" href="index.php">Batal</a>
        </p>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>