<?php
$host = "localhost";
$user = "root";  // your DB username
$pass = "";      // your DB password
$dbname = "studentportal";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    // Enable error mode
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
