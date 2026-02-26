<?php
// PAKSA IZIN CORS UNTUK SEMUA REQUEST
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

$host = '127.0.0.1'; 
$port = '4306'; 
$db   = 'db_produk'; 
$user = 'root';      
$pass = '';          

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

try {
     $konekdb = new PDO($dsn, $user, $pass);
     $konekdb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
     echo json_encode(["success" => false, "message" => "Gagal: " . $e->getMessage()]);
     exit;
}
?>