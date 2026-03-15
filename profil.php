<?php
// Configuration de la base de données
$host = 'localhost';
$dbname = 'ecoparakou';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", 
                   $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Configuration de la session
session_start([
    'cookie_lifetime' => 86400, // 24 heures
    'cookie_secure' => isset($_SERVER['HTTPS']),
    'cookie_httponly' => true
]);
?>