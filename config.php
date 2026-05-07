<?php
// Configuración de la tienda virtual - Base de datos MySQL en XAMPP
// Este archivo se incluye una sola vez al inicio de cada página

session_start();

// Configuración de la base de datos MySQL
$host = 'localhost';
$db = 'tienda_virtual';
$usuario = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $usuario, $password);
    // Configurar PDO para lanzar excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>
