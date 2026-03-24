<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "t_lap";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

//session_start();
define('BASE_URL', 'http://localhost/t_lap/');
?>
