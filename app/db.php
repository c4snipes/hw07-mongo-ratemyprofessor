<?php
session_start();  
$dsn = 'mysql:host=localhost;dbname=RateMyProfessor';
$username = 'root';
$password = '';

try {
    // Using positional arguments for broader compatibility:
    $pdo = new PDO(dsn: $dsn, username: $username, password: $password);
    $pdo->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
