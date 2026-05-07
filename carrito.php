<?php
// Página para visualizar el carrito de compras
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">🛒 Carrito de Compras</span>
        </div>
    </nav>

    <div class="container py-5">
        <h1 class="mb-4">Mi Carrito</h1>

        <?php if (empty($_SESSION['carrito'])): ?>
            <div class="alert alert-info" role="alert">
                Tu carrito está vacío. 
                <a href="index.php" class="alert-link">Ir al catálogo</a>
            </div>
        <?php else: ?>
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th class="text-end">Precio Unitario</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['carrito'] as $id => $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                            <td class="text-end"><?php echo number_format($item['precio'], 2, ',', '.'); ?> COP</td>
                            <td class="text-center"><?php echo $item['cantidad']; ?></td>
                            <td class="text-end">
                                <?php echo number_format($item['precio'] * $item['cantidad'], 2, ',', '.'); ?> COP
                            </td>
                            <td class="text-center">
                                <a href="remover.php?id=<?php echo $id; ?>" class="btn btn-sm btn-danger">
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Cálculo del total usando array_reduce -->
            <?php
            $total = array_reduce($_SESSION['carrito'], function ($suma, $item) {
                return $suma + ($item['precio'] * $item['cantidad']);
            }, 0);
            ?>

            <div class="row mt-5">
                <div class="col-md-8"></div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Resumen</h5>
                            <hr>
                            <h3 class="text-end">
                                <strong>Total: <?php echo number_format($total, 2, ',', '.'); ?> COP</strong>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="index.php" class="btn btn-secondary">
                    ← Volver al Catálogo
                </a>
                <form action="procesar_pago.php" method="POST" class="d-inline float-end">
                    <button type="submit" class="btn btn-success">
                        Proceder al Pago
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
