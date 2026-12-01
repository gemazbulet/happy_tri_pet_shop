<?php
require_once __DIR__ . '/../config/db.php';

// Hanya menerima POST (dari form di index.php), bukan dari URL biasa
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$produkID = trim($_POST['produkID'] ?? '');

try {
    $stmt = $pdo->prepare("DELETE FROM PRODUK WHERE produkID = :id");
    $stmt->execute([':id' => $produkID]);

    if ($stmt->rowCount() > 0) {
        setFlash('sukses', "Produk $produkID berhasil dihapus.");
    } else {
        setFlash('gagal', 'Produk tidak ditemukan.');
    }
} catch (PDOException $ex) {
    // 23503 = foreign_key_violation (produk masih dipakai di tabel lain)
    if ($ex->getCode() === '23503') {
        setFlash('gagal', "Produk $produkID tidak dapat dihapus karena sudah dipakai pada detail pesanan atau data stok.");
    } else {
        error_log($ex->getMessage());
        setFlash('gagal', 'Terjadi kesalahan saat menghapus produk.');
    }
}

header('Location: index.php');
exit;