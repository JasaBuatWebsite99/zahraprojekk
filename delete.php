<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

include 'konekdb.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Flutter mengirimkan 'id' melalui body request
    $id = $_POST['id'];

    try {
        // Ambil nama file foto dulu untuk dihapus dari folder uploads (opsional tapi bagus)
        $stmt_foto = $konekdb->prepare("SELECT foto FROM produk WHERE id = ?");
        $stmt_foto->execute([$id]);
        $row = $stmt_foto->fetch();
        
        if ($row && !empty($row['foto'])) {
            if (file_exists("uploads/" . $row['foto'])) {
                unlink("uploads/" . $row['foto']); // Hapus file fisik
            }
        }

        // Hapus data dari database
        $sql = "DELETE FROM produk WHERE id = ?";
        $stmt = $konekdb->prepare($sql);
        $stmt->execute([$id]);

        echo json_encode(["status" => "success", "message" => "Data berhasil dihapus"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>