<?php
$host = "localhost";
$db_name = "db_reclays";
$username = "root";
$password = ""; 

try {
    $conn = new PDO("mysql:host={$host};dbname={$db_name}", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $exception) {
    echo "Koneksi database gagal: " . $exception->getMessage();
}
?>