<?php
// Página de confirmación del pedido
require_once 'config.php';

$numero_pedido = $_GET['pedido'] ?? null;

if (!$numero_pedido) {
    header('Location: index.php');
    exit;
}

// Obtener información del pedido
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE numero_pedido = ?");
$stmt->execute([$numero_pedido]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    header('Location: index.php');
    exit;
}

// Obtener detalles del pedido
$stmt = $pdo->prepare("SELECT * FROM detalle_pedidos WHERE pedido_id = ?");
$stmt->execute([$pedido['id']]);
$detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">✅ Pedido Confirmado</span>
        </div>
    </nav>

    <div class="container py-5">
        <div class="alert alert-success" role="alert">
            <h4 class="alert-heading">¡Pago realizado exitosamente!</h4>
            <p>Tu pedido ha sido registrado en nuestra base de datos.</p>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Información del Pedido</h5>
                <p><strong>Número de Pedido:</strong> <span class="text-primary"><?php echo htmlspecialchars($numero_pedido); ?></span></p>
                <p><strong>Fecha:</strong> <?php echo date('d/m/Y H:i:s', strtotime($pedido['created_at'])); ?></p>
                <p><strong>Estado:</strong> <span class="badge bg-success"><?php echo ucfirst($pedido['estado']); ?></span></p>
            </div>
        </div>

        <h5>Detalles del Pedido</h5>
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Producto</th>
                    <th class="text-end">Precio Unitario</th>
                    <th class="text-center">Cantidad</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalles as $detalle): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($detalle['nombre_producto']); ?></td>
                        <td class="text-end"><?php echo number_format($detalle['precio_unitario'], 2, ',', '.'); ?> COP</td>
                        <td class="text-center"><?php echo $detalle['cantidad']; ?></td>
                        <td class="text-end"><?php echo number_format($detalle['subtotal'], 2, ',', '.'); ?> COP</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-md-8"></div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Total de la Compra</h5>
                        <hr>
                        <h3 class="text-end">
                            <strong><?php echo number_format($pedido['total'], 2, ',', '.'); ?> COP</strong>
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="index.php" class="btn btn-primary">
                Volver al Catálogo
            </a>
            <a href="mis_pedidos.php" class="btn btn-info">
                Ver Mis Pedidos
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
