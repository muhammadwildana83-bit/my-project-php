<?php
// 1. Headers (Wajib di paling atas)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

// 2. Aktifkan Error Reporting (Penting buat cari tahu Error 500)
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once 'database.php';

    $database = new Database();
    $db = $database->getConnection();

    // Cek apakah koneksi DB beneran ada
    if (!$db) {
        throw new Exception("Koneksi ke database gagal. Cek config.php!");
    }

    // 3. Query - Pastikan nama tabel 'messages' sudah benar di phpMyAdmin
    $query = "SELECT * FROM messages ORDER BY created_at DESC";
    $stmt = $db->prepare($query);
    
    if (!$stmt->execute()) {
        throw new Exception("Gagal menjalankan query: " . implode(" ", $stmt->errorInfo()));
    }

    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 4. Kirim Output (Jika kosong, kirim array kosong [])
    echo json_encode($messages ? $messages : []);

} catch (Exception $e) {
    // Jika ada error, kirim status 500 dan pesan error-nya
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage(),
        "file" => $e->getFile(),
        "line" => $e->getLine()
    ]);
}
?>