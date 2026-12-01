<?php
require_once __DIR__ . '/../config/db.php';

// Daftar kategori untuk dropdown
$kategori = $pdo->query("SELECT kategoriID, nama_kategori FROM KATEGORI ORDER BY nama_kategori")->fetchAll();

$errors = [];
$input  = ['kategoriID' => '', 'nama_produk' => '', 'deskripsi' => '', 'harga' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Ambil input dari form
    foreach ($input as $kolom => $nilai) {
        $input[$kolom] = trim($_POST[$kolom] ?? '');
    }

    // 2. Validasi sederhana
    if (!in_array($input['kategoriID'], array_column($kategori, 'kategoriid'), true)) {
        $errors[] = 'Kategori wajib dipilih.';
    }
    if ($input['nama_produk'] === '') {
        $errors[] = 'Nama produk wajib diisi.';
    } elseif (strlen($input['nama_produk']) > 100) {
        $errors[] = 'Nama produk maksimal 100 karakter.';
    }
    // DECIMAL(12,2): maksimal 10 digit bulat + 2 desimal, dan harus > 0
    if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $input['harga']) || (float) $input['harga'] <= 0) {
        $errors[] = 'Harga harus berupa angka lebih dari 0 (maksimal 2 angka desimal).';
    }

    // 3. Simpan jika tidak ada error
    if (empty($errors)) {
        try {
            $produkID = formatId('PR', nomorBerikutnya($pdo, 'PRODUK', 'produkID', 'PR'));

            $stmt = $pdo->prepare(
                "INSERT INTO PRODUK (produkID, kategoriID, nama_produk, deskripsi, harga)
                 VALUES (:id, :kategori, :nama, :deskripsi, :harga)"
            );
            $stmt->execute([
                ':id'        => $produkID,
                ':kategori'  => $input['kategoriID'],
                ':nama'      => $input['nama_produk'],
                ':deskripsi' => ($input['deskripsi'] === '' ? null : $input['deskripsi']), // kolom boleh NULL
                ':harga'     => $input['harga'],
            ]);

            setFlash('sukses', "Produk $produkID berhasil ditambahkan.");
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $errors[] = 'Gagal menyimpan produk. Silakan coba lagi.';
        }
    }
}

$judul = 'Tambah Produk';
$base  = '../';
require __DIR__ . '/../layout/header.php';
?>

<h1>Tambah Produk</h1>

<?php if ($errors): ?>
    <div class="alert alert-gagal">
        <ul style="margin:0; padding-left:18px;">
            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <form method="POST" action="create.php">
        <label for="kategoriID">Kategori</label>
        <select name="kategoriID" id="kategoriID" required>
            <option value="">-- Pilih kategori --</option>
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
            <button type="submit" class="btn">Simpan</button>
            <a class="btn btn-gray" href="index.php">Batal</a>
        </p>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>