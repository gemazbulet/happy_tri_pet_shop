<?php
/**
 * config/db.php
 * Koneksi PostgreSQL (PDO) + fungsi bantu untuk seluruh halaman.
 */

// ===== 1. PENGATURAN KONEKSI =====
$host     = 'localhost';
$port     = '5432';
$dbname   = 'happy_tri_pet_shop';
$user     = 'postgres';
$password = 'Gemaz531';

date_default_timezone_set('Asia/Jakarta');

// Session dipakai untuk pesan sukses/gagal (flash message)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===== 2. MEMBUAT KONEKSI PDO =====
try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // error jadi exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // hasil berupa array asosiatif
            PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statement asli
            PDO::ATTR_CASE               => PDO::CASE_LOWER,        // nama kolom hasil = huruf kecil
        ]
    );
} catch (PDOException $ex) {
    http_response_code(500);
    // Pesan detail ini hanya untuk tahap belajar; hapus pada aplikasi sungguhan.
    exit('Koneksi database gagal: ' . $ex->getMessage());
}

// ===== 3. FUNGSI BANTU =====

// Mengamankan teks sebelum dicetak ke HTML (mencegah XSS)
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Format angka menjadi Rupiah, contoh: 45000 -> "Rp 45.000"
function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

// Pesan sekali tampil (disimpan di session, dihapus setelah dibaca)
function setFlash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambilFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

// Membuat nomor urut ID berikutnya, contoh: PR01..PR07 -> 8
// $tabel, $kolom, $prefix hanya diisi dari kode kita sendiri (bukan input pengguna).
function nomorBerikutnya(PDO $pdo, string $tabel, string $kolom, string $prefix): int
{
    $mulai = strlen($prefix) + 1;
    $sql = "SELECT COALESCE(MAX(CAST(SUBSTRING($kolom FROM $mulai) AS INTEGER)), 0) + 1
            FROM $tabel
            WHERE $kolom ~ '^{$prefix}[0-9]+\$'";
    return (int) $pdo->query($sql)->fetchColumn();
}

// Gabungkan prefix + nomor, contoh: ('PR', 8) -> "PR08"
function formatId(string $prefix, int $nomor): string
{
    return $prefix . str_pad((string) $nomor, 2, '0', STR_PAD_LEFT);
}