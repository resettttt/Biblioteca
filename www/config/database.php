<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'biblioteca_user');
define('DB_PASS', 'biblioteca123');
define('DB_NAME', 'biblioteca');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME,
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}