<?php
// Archivo para remover productos del carrito
require_once 'config.php';

// Obtener el ID del producto a remover desde la URL
$id = $_GET['id'] ?? null;

// Validar que el ID sea numérico
if (is_numeric($id)) {
    $id = (int)$id;
    
    // Remover el producto del carrito
    if (isset($_SESSION['carrito'][$id])) {
        unset($_SESSION['carrito'][$id]);
    }
}

// Patrón PRG (Post-Redirect-Get):
// Redirigir al usuario al carrito después de remover el producto.
// Aunque aquí usamos GET, implementamos la redirección para mantener consistencia
// y evitar resubmisiones si el usuario recarga la página.
header('Location: carrito.php');
exit;
?>
