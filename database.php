<?php
require_once 'config.php';

class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            // LAPISAN KEAMANAN 2: Menggunakan PDO dengan charset utf8mb4
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            
            // LAPISAN KEAMANAN 3: Atur Error Mode & Matikan Emulasi Prepared Statements
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
        } catch(PDOException $exception) {
            // Jangan tampilkan detail error database ke client
            http_response_code(500);
            echo json_encode(["message" => "Connection error. Check logs."]);
            exit;
        }

        return $this->conn;
    }
}