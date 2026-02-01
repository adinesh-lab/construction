<?php
// Database connection using PDO
$db_host = '127.0.0.1';
$db_name = 'smart_construction';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    die('DB Connection error: ' . $e->getMessage());
}

function esc($s){ return htmlspecialchars($s, ENT_QUOTES); }

?>
