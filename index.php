<?php
// Página principal de la tienda - Catálogo de productos
require_once 'config.php';

// Obtener todos los productos de la base de datos
$stmt = $pdo->query("SELECT id, nombre, precio FROM productos ORDER BY id");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Virtual - Catálogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">🛒 Tienda Virtual</span>
            <a href="carrito.php" class="btn btn-warning">
                Ver Carrito
                <?php if (!empty($_SESSION['carrito'])): ?>
                    <span class="badge bg-danger"><?php echo count($_SESSION['carrito']); ?></span>
                <?php endif; ?>
            </a>
        </div>
    </nav>

    <div class="container py-5">
        <h1 class="mb-4">Catálogo de Productos</h1>
        
        <div class="row">
            <?php foreach ($productos as $producto): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                            <p class="card-text">
                                <strong>Precio:</strong> 
                                <?php echo number_format($producto['precio'], 2, ',', '.'); ?> COP
                            </p>
                        </div>
                        <div class="card-footer bg-white">
                            <form action="agregar.php" method="POST">
                                <div class="mb-3">
                                    <label for="cantidad_<?php echo $producto['id']; ?>" class="form-label">Cantidad:</label>
                                    <input type="number" class="form-control" name="cantidad" 
                                           id="cantidad_<?php echo $producto['id']; ?>" 
                                           value="1" min="1" required>
                                </div>
                                <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                                <button type="submit" class="btn btn-primary w-100">
                                    Agregar al Carrito
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
