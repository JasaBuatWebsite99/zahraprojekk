<?php
// Header untuk mengizinkan akses dari Flutter (CORS)
header("Access-Control-Allow-Origin: *");
header('Content-Type: application/json');
include 'konekdb.php';

// Menangkap ID dari URL, misal: detail.php?id=1
// Menggunakan intval untuk keamanan agar hanya angka yang diproses
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    // Mengambil semua kolom (termasuk kolom 'foto') berdasarkan ID
    $stmt = $konekdb->prepare("SELECT * FROM produk WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $produk = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($produk) {
        // Mengirimkan data produk dalam format JSON ke Flutter
        echo json_encode($produk);
    } else {
        // Jika ID tidak ditemukan di database
        echo json_encode(['error' => 'Produk tidak ditemukan']);
    }
} catch (PDOException $e) {
    // Menampilkan error jika terjadi masalah pada koneksi/query
    echo json_encode(['error' => $e->getMessage()]);
}
?>