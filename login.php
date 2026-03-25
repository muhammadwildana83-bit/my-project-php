<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 1. Panggil file database
require_once 'database.php';

// 2. Inisialisasi Class Database & Ambil Koneksi
$database = new Database();
$db = $database->getConnection();

// 3. Baca Data JSON dari React
$json = file_get_contents('php://input');
$data = json_decode($json);

if ($_SERVER["REQUEST_METHOD"] == "POST" && $data) {
    $email = $data->email ?? '';
    $password = $data->password ?? '';

    try {
        // 4. Gunakan Prepared Statement (Gaya PDO) - Lebih Aman!
        $query = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            echo json_encode([
                "status" => "success", 
                "message" => "Berhasil masuk!",
                "username" => $user['username']
            ]);
        } else {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Email atau Password salah."]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Server Error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Request tidak valid"]);
}