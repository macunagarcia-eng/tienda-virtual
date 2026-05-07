<?php
// Archivo para agregar productos al carrito
require_once 'config.php';

// Validar que se recibió el formulario por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Obtener los datos del formulario
$producto_id = $_POST['producto_id'] ?? null;
$cantidad = $_POST['cantidad'] ?? 1;

// Validar que el ID del producto sea numérico
if (!is_numeric($producto_id)) {
    header('Location: index.php');
    exit;
}

// Convertir a entero
$producto_id = (int)$producto_id;

// IMPORTANTE: Consultar el precio REAL desde la base de datos
// Nunca confiar en el precio que llega del formulario (podría ser manipulado)
$stmt = $pdo->prepare("SELECT id, nombre, precio FROM productos WHERE id = ?");
$stmt->execute([$producto_id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

// Validar que el producto existe
if (!$producto) {
    header('Location: index.php');
    exit;
}

// Validar que la cantidad sea numérica y positiva
if (!is_numeric($cantidad) || $cantidad < 1) {
    $cantidad = 1;
}
$cantidad = (int)$cantidad;

// Inicializar el carrito en la sesión si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Agregar o actualizar el producto en el carrito
if (isset($_SESSION['carrito'][$producto_id])) {
    // Si el producto ya existe en el carrito, incrementar la cantidad
    $_SESSION['carrito'][$producto_id]['cantidad'] += $cantidad;
} else {
    // Si es nuevo, agregarlo al carrito
    $_SESSION['carrito'][$producto_id] = [
        'nombre' => $producto['nombre'],
        'precio' => $producto['precio'],
        'cantidad' => $cantidad
    ];
}

// Patrón PRG (Post-Redirect-Get):
// Redirigir al usuario al carrito después de agregar el producto.
// Esto previene que si el usuario presiona F5 (actualizar),
// no se agregue el producto nuevamente (evita doble submit).
header('Location: carrito.php');
exit;
?>
