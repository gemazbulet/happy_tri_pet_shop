<?php
require_once __DIR__ . '/../config/db.php';

// ===== 1. DATA UNTUK DROPDOWN =====
// Hanya pelanggan dengan akun aktif yang boleh membuat pesanan
$daftarPelanggan = $pdo->query(
    "SELECT pl.pelangganID, u.nama
     FROM PELANGGAN pl
     JOIN PENGGUNA u ON pl.penggunaID = u.penggunaID
     WHERE u.status_aktif = TRUE
     ORDER BY u.nama"
)->fetchAll();

$daftarAdmin = $pdo->query(
    "SELECT a.adminID, u.nama
     FROM ADMIN a
     JOIN PENGGUNA u ON a.penggunaID = u.penggunaID
     ORDER BY u.nama"
)->fetchAll();

$daftarProduk = $pdo->query("SELECT produkID, nama_produk, harga FROM PRODUK ORDER BY nama_produk")->fetchAll();

// Peta produkID => harga. Harga SELALU diambil dari database, bukan dari form.
$hargaProduk = [];
foreach ($daftarProduk as $p) {
    $hargaProduk[$p['produkid']] = $p['harga'];
}

$daftarStatus = ['Menunggu', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
$jumlahBaris  = 3; // jumlah baris produk pada form

// ===== 2. NILAI AWAL FORM =====
$errors = [];
$old = [
    'pelangganID'    => '',
    'adminID'        => '',
    'tanggal_pesan'  => date('Y-m-d'),
    'status_pesanan' => 'Menunggu',
    'produkID'       => array_fill(0, $jumlahBaris, ''),
    'jumlah'         => array_fill(0, $jumlahBaris, ''),
];

// ===== 3. PROSES FORM =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['pelangganID']    = trim($_POST['pelangganID'] ?? '');
    $old['adminID']        = trim($_POST['adminID'] ?? '');
    $old['tanggal_pesan']  = trim($_POST['tanggal_pesan'] ?? '');
    $old['status_pesanan'] = trim($_POST['status_pesanan'] ?? '');

    $postProduk = is_array($_POST['produkID'] ?? null) ? $_POST['produkID'] : [];
    $postJumlah = is_array($_POST['jumlah'] ?? null) ? $_POST['jumlah'] : [];
    for ($i = 0; $i < $jumlahBaris; $i++) {
        $old['produkID'][$i] = trim((string) ($postProduk[$i] ?? ''));
        $old['jumlah'][$i]   = trim((string) ($postJumlah[$i] ?? ''));
    }

    // --- Validasi data utama ---
    if (!in_array($old['pelangganID'], array_column($daftarPelanggan, 'pelangganid'), true)) {
        $errors[] = 'Pelanggan wajib dipilih.';
    }
    // adminID boleh kosong (NULL) = pesanan belum diproses admin
    if ($old['adminID'] !== '' && !in_array($old['adminID'], array_column($daftarAdmin, 'adminid'), true)) {
        $errors[] = 'Admin tidak valid.';
    }
    $tgl = DateTime::createFromFormat('Y-m-d', $old['tanggal_pesan']);
    if (!$tgl || $tgl->format('Y-m-d') !== $old['tanggal_pesan']) {
        $errors[] = 'Tanggal pesan tidak valid.';
    }
    if (!in_array($old['status_pesanan'], $daftarStatus, true)) {
        $errors[] = 'Status pesanan tidak valid.';
    }

    // --- Validasi baris produk, gabungkan produk yang dipilih dua kali ---
    $items = []; // bentuk: produkID => jumlah
    for ($i = 0; $i < $jumlahBaris; $i++) {
        $pid = $old['produkID'][$i];
        $jml = $old['jumlah'][$i];
        if ($pid === '' && $jml === '') {
            continue; // baris kosong diabaikan
        }
        $baris = $i + 1;
        if (!isset($hargaProduk[$pid])) {
            $errors[] = "Baris $baris: produk belum dipilih.";
            continue;
        }
        if (!ctype_digit($jml) || (int) $jml < 1 || (int) $jml > 99999) {
            $errors[] = "Baris $baris: jumlah harus bilangan bulat 1 sampai 99999.";
            continue;
        }
        $items[$pid] = ($items[$pid] ?? 0) + (int) $jml;
    }
    if (empty($items)) {
        $errors[] = 'Pesanan harus memuat minimal satu produk.';
    }

    // --- Simpan ke database ---
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // a. Hitung total dari harga di database
            $total = 0;
            foreach ($items as $pid => $jml) {
                $total += round((float) $hargaProduk[$pid] * $jml, 2);
            }

            // b. Simpan ke tabel PESANAN
            $pesananID = formatId('PS', nomorBerikutnya($pdo, 'PESANAN', 'pesananID', 'PS'));
            $stmt = $pdo->prepare(
                "INSERT INTO PESANAN (pesananID, pelangganID, adminID, tanggal_pesan, status_pesanan, total_harga)
                 VALUES (:id, :pelanggan, :admin, :tanggal, :status, :total)"
            );
            $stmt->execute([
                ':id'        => $pesananID,
                ':pelanggan' => $old['pelangganID'],
                ':admin'     => ($old['adminID'] === '' ? null : $old['adminID']), // kosong -> NULL
                ':tanggal'   => $old['tanggal_pesan'],
                ':status'    => $old['status_pesanan'],
                ':total'     => number_format($total, 2, '.', ''),
            ]);

            // c. Simpan tiap produk ke tabel DETAIL_PESANAN
            $noDetail = nomorBerikutnya($pdo, 'DETAIL_PESANAN', 'detailPesananID', 'DP');
            $stmtDetail = $pdo->prepare(
                "INSERT INTO DETAIL_PESANAN (detailPesananID, pesananID, produkID, jumlah, subtotal)
                 VALUES (:id, :pesanan, :produk, :jumlah, :subtotal)"
            );
            foreach ($items as $pid => $jml) {
                $subtotal = round((float) $hargaProduk[$pid] * $jml, 2);
                $stmtDetail->execute([
                    ':id'       => formatId('DP', $noDetail++),
                    ':pesanan'  => $pesananID,
                    ':produk'   => $pid,
                    ':jumlah'   => $jml,
                    ':subtotal' => number_format($subtotal, 2, '.', ''),
                ]);
            }

            $pdo->commit(); // semua berhasil -> simpan permanen

            setFlash('sukses', "Pesanan $pesananID berhasil dibuat dengan total " . rupiah($total) . '.');
            header('Location: create.php');
            exit;
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack(); // ada yang gagal -> batalkan semuanya
            }
            error_log($ex->getMessage());
            $errors[] = 'Gagal menyimpan pesanan. Silakan coba lagi.';
        }
    }
}

// ===== 4. 5 PESANAN TERBARU (untuk bukti data tersimpan) =====
$pesananTerbaru = $pdo->query(
    "SELECT p.pesananID, u.nama AS nama_pelanggan, p.tanggal_pesan, p.status_pesanan, p.total_harga
     FROM PESANAN p
     JOIN PELANGGAN pl ON p.pelangganID = pl.pelangganID
     JOIN PENGGUNA u ON pl.penggunaID = u.penggunaID
     ORDER BY p.tanggal_pesan DESC, p.pesananID DESC
     LIMIT 5"
)->fetchAll();

$judul = 'Buat Pesanan';
$base  = '../';
require __DIR__ . '/../layout/header.php';
?>

<h1>Buat Pesanan Baru</h1>

<?php if ($errors): ?>
    <div class="alert alert-gagal">
        <ul style="margin:0; padding-left:18px;">
            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <form method="POST" action="create.php">
        <label for="pelangganID">Pelanggan</label>
        <select name="pelangganID" id="pelangganID" required>
            <option value="">-- Pilih pelanggan --</option>
            <?php foreach ($daftarPelanggan as $pl): ?>
                <option value="<?= e($pl['pelangganid']) ?>"
                    <?= $old['pelangganID'] === $pl['pelangganid'] ? 'selected' : '' ?>>
                    <?= e($pl['pelangganid'] . ' - ' . $pl['nama']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="adminID">Admin yang memproses (boleh dikosongkan)</label>
        <select name="adminID" id="adminID">
            <option value="">-- Belum diproses --</option>
            <?php foreach ($daftarAdmin as $a): ?>
                <option value="<?= e($a['adminid']) ?>"
                    <?= $old['adminID'] === $a['adminid'] ? 'selected' : '' ?>>
                    <?= e($a['adminid'] . ' - ' . $a['nama']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="tanggal_pesan">Tanggal Pesan</label>
        <input type="date" name="tanggal_pesan" id="tanggal_pesan"
               value="<?= e($old['tanggal_pesan']) ?>" required>

        <label for="status_pesanan">Status Pesanan</label>
        <select name="status_pesanan" id="status_pesanan" required>
            <?php foreach ($daftarStatus as $s): ?>
                <option value="<?= e($s) ?>" <?= $old['status_pesanan'] === $s ? 'selected' : '' ?>>
                    <?= e($s) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Produk yang dipesan</label>
        <?php for ($i = 0; $i < $jumlahBaris; $i++): ?>
            <div class="item-row">
                <select name="produkID[]" <?= $i === 0 ? 'required' : '' ?>>
                    <option value="">-- Pilih produk --</option>
                    <?php foreach ($daftarProduk as $p): ?>
                        <option value="<?= e($p['produkid']) ?>"
                            <?= $old['produkID'][$i] === $p['produkid'] ? 'selected' : '' ?>>
                            <?= e($p['nama_produk']) ?> (<?= rupiah($p['harga']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="jumlah[]" min="1" max="99999" placeholder="Jumlah"
                       value="<?= e($old['jumlah'][$i]) ?>" <?= $i === 0 ? 'required' : '' ?>>
            </div>
        <?php endfor; ?>
        <p class="muted">Baris 1 wajib diisi. Baris 2 dan 3 opsional. Total harga dihitung otomatis.</p>

        <p>
            <button type="submit" class="btn">Simpan Pesanan</button>
            <a class="btn btn-gray" href="../index.php">Batal</a>
        </p>
    </form>
</div>

<h2>5 Pesanan Terbaru</h2>
<table>
    <thead>
        <tr><th>ID</th><th>Pelanggan</th><th>Tanggal</th><th>Status</th><th class="right">Total</th></tr>
    </thead>
    <tbody>
    <?php foreach ($pesananTerbaru as $ps): ?>
        <tr>
            <td><?= e($ps['pesananid']) ?></td>
            <td><?= e($ps['nama_pelanggan']) ?></td>
            <td><?= e($ps['tanggal_pesan']) ?></td>
            <td><?= e($ps['status_pesanan']) ?></td>
            <td class="right"><?= rupiah($ps['total_harga']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layout/footer.php'; ?>