<?php
$host = 'localhost';
$dbname = 'users';
$username = 'root'; // Adjust to your database credentials
$password = ''; // Adjust to your database credentials

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>