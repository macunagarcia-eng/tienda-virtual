<?php
// Archivo para procesar el pago y guardar la orden en la base de datos
require_once 'config.php';

// Validar que el carrito no esté vacío
if (empty($_SESSION['carrito'])) {
    header('Location: carrito.php');
    exit;
}

// Validar que se recibió por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: carrito.php');
    exit;
}

try {
    // Iniciar transacción para garantizar integridad de datos
    $pdo->beginTransaction();
    
    // Calcular el total
    $total = array_reduce($_SESSION['carrito'], function ($suma, $item) {
        return $suma + ($item['precio'] * $item['cantidad']);
    }, 0);
    
    // Generar número de pedido único
    $numero_pedido = 'PED-' . date('YmdHis') . '-' . rand(1000, 9999);
    
    // Insertar pedido en la tabla pedidos
    $stmt = $pdo->prepare("
        INSERT INTO pedidos (numero_pedido, total, estado)
        VALUES (?, ?, 'completado')
    ");
    $stmt->execute([$numero_pedido, $total]);
    
    // Obtener el ID del pedido insertado
    $pedido_id = $pdo->lastInsertId();
    
    // Insertar detalles del pedido
    $stmt = $pdo->prepare("
        INSERT INTO detalle_pedidos (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($_SESSION['carrito'] as $producto_id => $item) {
        $subtotal = $item['precio'] * $item['cantidad'];
        $stmt->execute([
            $pedido_id,
            $producto_id,
            $item['nombre'],
            $item['precio'],
            $item['cantidad'],
            $subtotal
        ]);
    }
    
    // Confirmar la transacción
    $pdo->commit();
    
    // Limpiar el carrito
    $_SESSION['carrito'] = [];
    
    // Redirigir a página de confirmación con el número de pedido
    header('Location: confirmacion.php?pedido=' . urlencode($numero_pedido));
    exit;
    
} catch (PDOException $e) {
    // Si hay error, deshacer la transacción
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die("Error al procesar el pago: " . $e->getMessage());
}
?>
