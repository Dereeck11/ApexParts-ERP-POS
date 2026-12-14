<?php
// core/db.php — Conexión PDO a MySQL/MariaDB con soporte de variables de entorno
$host    = getenv('APEXPARTS_DB_HOST') ?: 'localhost';
$db      = getenv('APEXPARTS_DB_NAME') ?: 'apexparts_db';
$user    = getenv('APEXPARTS_DB_USER') ?: 'root';
$pass    = getenv('APEXPARTS_DB_PASS');
if ($pass === false) {
    $pass = ''; // Valor por defecto local en XAMPP
}
$charset = 'utf8mb4';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (\PDOException $e) {
    error_log('[ApexParts DB] ' . $e->getMessage());
    http_response_code(500);
    die('Error interno de conexión con la base de datos.');
}
