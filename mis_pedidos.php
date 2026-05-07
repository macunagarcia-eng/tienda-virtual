<?php
// Página para ver todos los pedidos registrados en la base de datos
require_once 'config.php';

// Obtener todos los pedidos
$stmt = $pdo->query("
    SELECT p.*, COUNT(dp.id) as cantidad_items
    FROM pedidos p
    LEFT JOIN detalle_pedidos dp ON p.id = dp.pedido_id
    GROUP BY p.id
    ORDER BY p.created_at DESC
");
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">📦 Mis Pedidos</span>
            <a href="index.php" class="btn btn-warning">Volver a la Tienda</a>
        </div>
    </nav>

    <div class="container py-5">
        <h1 class="mb-4">Historial de Pedidos</h1>

        <?php if (empty($pedidos)): ?>
            <div class="alert alert-info" role="alert">
                No hay pedidos registrados aún.
                <a href="index.php" class="alert-link">Ir al catálogo</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Número de Pedido</th>
                            <th>Fecha</th>
                            <th class="text-center">Items</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $pedido): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($pedido['numero_pedido']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($pedido['created_at'])); ?></td>
                                <td class="text-center"><?php echo $pedido['cantidad_items']; ?></td>
                                <td class="text-end"><?php echo number_format($pedido['total'], 2, ',', '.'); ?> COP</td>
                                <td class="text-center">
                                    <span class="badge bg-success"><?php echo ucfirst($pedido['estado']); ?></span>
                                </td>
                                <td class="text-center">
                                    <a href="confirmacion.php?pedido=<?php echo urlencode($pedido['numero_pedido']); ?>" class="btn btn-sm btn-info">
                                        Ver Detalles
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="mt-4">
            <a href="index.php" class="btn btn-secondary">
                ← Volver al Catálogo
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
