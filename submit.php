<?php
// submit.php
header("Access-Control-Allow-Origin: http://localhost:5173"); // Port Vite kamu
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Jika request adalah OPTIONS (pre-flight), langsung sukseskan
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

include_once 'database.php';

$database = new Database();
$db = $database->getConnection();

// Mengambil data JSON dari React
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->name) && !empty($data->email) && !empty($data->message)) {
    // LAPISAN KEAMANAN: Prepared Statements
    $query = "INSERT INTO contacts (name, email, message) VALUES (:name, :email, :message)";
    $stmt = $db->prepare($query);

    // Sanitasi data
    $name = htmlspecialchars(strip_tags($data->name));
    $email = htmlspecialchars(strip_tags($data->email));
    $message = htmlspecialchars(strip_tags($data->message));

    // Bind data
    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":message", $message);

    if($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array("message" => "Pesan berhasil terkirim!"));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Gagal mengirim pesan."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Data tidak lengkap."));
}
?>