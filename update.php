<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

include 'konekdb.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id    = $_POST['id'];
    $kode  = $_POST['kode'];
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];

    try {
        // 1. Cek apakah ada foto baru yang diunggah
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $target_dir = "uploads/";
            $file_name = time() . "_" . basename($_FILES["foto"]["name"]);
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                // Update dengan foto baru
                $sql = "UPDATE produk SET kode=?, nama=?, harga=?, foto=? WHERE id=?";
                $stmt = $konekdb->prepare($sql);
                $stmt->execute([$kode, $nama, $harga, $file_name, $id]);
            }
        } else {
            // Update tanpa mengganti foto
            $sql = "UPDATE produk SET kode=?, nama=?, harga=? WHERE id=?";
            $stmt = $konekdb->prepare($sql);
            $stmt->execute([$kode, $nama, $harga, $id]);
        }

        echo json_encode(["status" => "success", "message" => "Data berhasil diupdate"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>