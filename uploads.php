<?php
// 1. Header CORS - Supaya Flutter Web tidak memblokir akses file/gambar
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// Langsung berhenti jika browser hanya mengecek koneksi (Pre-flight request)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

// 2. Pengaturan Folder (Sinkron dengan create.php menggunakan path absolut)
$target_dir = $_SERVER['DOCUMENT_ROOT'] . "/produk/uploads/"; 

// Buat folder 'uploads' secara otomatis jika belum ada di Windows/XAMPP
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// 3. Cek apakah ada file "foto" yang dikirim
if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
    
    // Ambil ekstensi asli (seperti jpg atau png) agar browser mengenali format gambarnya
    $ext = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
    
    // Penamaan file unik menggunakan timestamp (Contoh: 1740300000.jpg)
    // Titik (.) sangat penting agar Flutter Web bisa menampilkan gambar dengan benar
    $file_name = time() . "." . $ext;
    $target_file = $target_dir . $file_name;

    // 4. Proses pemindahan file dari folder sementara (tmp) ke folder tujuan akhir
    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
        echo json_encode([
            "status" => "success",
            "message" => "Gambar berhasil diunggah",
            "file" => $file_name // Nama file ini yang akan disimpan ke database
        ]);
    } else {
        echo json_encode([
            "status" => "error", 
            "message" => "Gagal memindahkan file. Cek izin akses folder uploads di Windows."
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Tidak ada file yang diterima atau terjadi kesalahan pada file."
    ]);
}
?>