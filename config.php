<?php
// LAPISAN KEAMANAN 1: Matikan pelaporan error ke layar (display_errors)
// Agar peretas tidak bisa melihat struktur folder/database saat terjadi error
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'api_portfolio_db'); // Pastikan nanti kamu buat DB dengan nama ini di Laragon
define('DB_USER', 'root');
define('DB_PASS', '');

// Header Keamanan Dasar
header("Access-Control-Allow-Origin: http://localhost:5173"); // Sesuaikan port Vite kamu
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle Preflight Request (CORS)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
} 