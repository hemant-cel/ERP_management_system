<?php
$host     = "127.0.0.1";  // localhost ki jagah yeh likho
$port     = "3306";        // MySQL Workbench default port
$dbname   = "erp_db";
$username = "root";
$password = "Hemant@123";  // Jo aapne Workbench install karte time set kiya tha

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage()); // exact error dikhayega
}
?>