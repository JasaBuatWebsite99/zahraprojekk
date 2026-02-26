<?php
// Header agar bisa diakses oleh Flutter Web
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json; charset=UTF-8");

include 'konekdb.php'; 

// Ambil data dari Flutter
$kode  = $_POST['kode'] ?? '';
$nama  = $_POST['nama'] ?? '';
$harga = $_POST['harga'] ?? 0;
$foto  = "";

try {
    // Proses upload foto jika ada
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $foto = time() . '_' . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto);
    }

    // Simpan ke database
    $stmt = $konekdb->prepare("INSERT INTO produk (kode, nama, harga, foto) VALUES (?, ?, ?, ?)");
    $result = $stmt->execute([$kode, $nama, $harga, $foto]);

    if ($result) {
        echo json_encode(["status" => "success", "message" => "Berhasil"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal Simpan"]);
    }

} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>