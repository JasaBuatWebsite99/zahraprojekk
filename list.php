<?php
// 1. Header CORS - Sangat penting agar Flutter (terutama Web) bisa mengakses API
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

// Jika browser mengirim permintaan pre-flight (OPTIONS), langsung berhenti di sini
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

/**
 * 2. Hubungkan ke database
 * Sesuaikan nama file koneksi kamu (konekdb.php atau conn.php)
 * Pastikan isinya menggunakan PDO karena kode di bawah menggunakan PDO
 */
include 'konekdb.php'; 

try {
    // 3. Ambil data dari tabel 'produk' urut berdasarkan yang terbaru
    $stmt = $konekdb->prepare("SELECT * FROM produk ORDER BY id DESC");
    $stmt->execute();
    $produk = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $data_final = [];
    
    foreach ($produk as $row) {
        $data_final[] = [
            "id"    => $row['id'],
            "kode"  => $row['kode'] ?? '-',
            "nama"  => $row['nama'] ?? 'Tanpa Nama',
            "harga" => $row['harga'] ?? 0,
            
            /** * PENYESUAIAN:
             * Berdasarkan screenshot phpMyAdmin kamu, nama kolomnya adalah 'foto'.
             * Jadi kita ambil $row['foto'].
             */
            "foto"  => $row['foto'] ?? '' 
        ];
    }
    
    // 4. Kirim hasil akhir dalam format JSON
    echo json_encode($data_final);

} catch (PDOException $e) {
    // Jika ada error database
    http_response_code(500);
    echo json_encode([
        'status' => 'error', 
        'message' => 'Database Error: ' . $e->getMessage()
    ]);
}
?>