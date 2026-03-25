<?php
// 1. IZIN AKSES (CORS) - Biar React gak diblokir
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Tangani request "cek ombak" (preflight) dari browser
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

// 2. KONEKSI DATABASE
$host = "localhost";
$user = "root";
$pass = ""; // Kosongkan kalau pakai standar Laragon
$db   = "api_portfolio_db"; // Ganti sesuai nama database kamu

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Koneksi gagal"]));
}

// 3. AMBIL DATA DARI REACT (JSON)
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (isset($data['name']) && isset($data['email']) && isset($data['message'])) {
    $name    = $conn->real_escape_string($data['name']);
    $email   = $conn->real_escape_string($data['email']);
    $message = $conn->real_escape_string($data['message']);

    // 4. SIMPAN KE DATABASE
    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Pesan tersimpan!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal simpan ke DB"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
}

$conn->close();
?>
