<?php
// Ganti sesuaikan dengan database kamu
$conn = mysqli_connect("localhost", "root", "", "api_portfolio_db");

$username = "Wildan";
$email = "admin@wildan.com";
$pass = "kopi123";

// Di-hash biar aman & bisa dibaca sama password_verify di login.php nanti
$hashed = password_hash($pass, PASSWORD_BCRYPT);

$sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed')";

if (mysqli_query($conn, $sql)) {
    echo "Admin Berhasil Dibuat! Sekarang coba login lewat React.";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>