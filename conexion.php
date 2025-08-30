<?php
$host = "bd57ea3nvowsllr2jjho-mysql.services.clever-cloud.com";
$dbname = "bd57ea3nvowsllr2jjho";
$user = "ukii8uk6j0z9qgaz";
$password = "Tqu9xesONqwvEUPIui4z";
$port = 3306;

try {
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "✅ Conexión exitosa a Clever Cloud MySQL";
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}
