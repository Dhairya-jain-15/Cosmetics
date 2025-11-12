<?php
$host = 'localhost';
$dbname = 'makeup';
$username = 'root';
$password = null;

try {

    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,   // throw exceptions
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false            
        ]
    );

} catch (PDOException $err) {
    error_log("Database Connection Error: " . $err->getMessage());
    die("Database connection failed. Please try again later.");
}
?>
