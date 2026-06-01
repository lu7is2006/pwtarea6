<?php
// Reporte de errores activado para diagnóstico visual directo en producción
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// CONFIGURACIÓN REMOTA OFICIAL DE TU HOSTING (INFINITYFREE)
$host = 'sql308.infinityfree.com'; 
$db   = 'if0_41910940_restaurante'; // Nombre oficial con prefijo en internet
$user = 'if0_41910940'; 
$pass = 'sd3vdhd1ivaE3Ek';          // Tu clave oficial de MySQL actualizada
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Conexión segura mediante PDO al servidor remoto
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Error crítico de conexión a la base de datos remota: " . $e->getMessage());
}
?>