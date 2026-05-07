<?php
// Archivo setup: Crea la base de datos y tabla en MySQL
// Accede a: http://localhost/tiendavirtual/setup.php

$host = 'localhost';
$usuario = 'root';
$password = '';

try {
    // Conectar a MySQL sin especificar base de datos
    $pdo = new PDO("mysql:host=$host", $usuario, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Crear la base de datos
    $pdo->exec("CREATE DATABASE IF NOT EXISTS tienda_virtual CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Base de datos 'tienda_virtual' creada/verificada<br>";
    
    // Conectar a la base de datos
    $pdo = new PDO("mysql:host=$host;dbname=tienda_virtual;charset=utf8mb4", $usuario, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Crear tabla de productos
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS productos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(255) NOT NULL,
            precio DECIMAL(10, 2) NOT NULL,
            descripcion TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "✓ Tabla 'productos' creada/verificada<br>";
    
    // Crear tabla de pedidos
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS pedidos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            numero_pedido VARCHAR(50) UNIQUE NOT NULL,
            total DECIMAL(10, 2) NOT NULL,
            estado VARCHAR(50) DEFAULT 'completado',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "✓ Tabla 'pedidos' creada/verificada<br>";
    
    // Crear tabla de detalles de pedidos
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS detalle_pedidos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            pedido_id INT NOT NULL,
            producto_id INT NOT NULL,
            nombre_producto VARCHAR(255) NOT NULL,
            precio_unitario DECIMAL(10, 2) NOT NULL,
            cantidad INT NOT NULL,
            subtotal DECIMAL(10, 2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
            FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "✓ Tabla 'detalle_pedidos' creada/verificada<br>";
    
    // Verificar si hay productos
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM productos");
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($resultado['count'] == 0) {
        // Insertar productos de ejemplo
        $pdo->exec("
            INSERT INTO productos (nombre, precio, descripcion) VALUES
            ('Laptop HP Pavilion', 850.50, 'Laptop de 15 pulgadas con Intel i5'),
            ('Mouse Logitech', 35.99, 'Mouse inalámbrico ergonómico'),
            ('Teclado Mecánico', 120.00, 'Teclado gaming con switches mecánicos'),
            ('Monitor LG 27\"', 350.00, 'Monitor LED Full HD'),
            ('Cable HDMI', 15.50, 'Cable HDMI 2.0 de 2 metros'),
            ('Headphones Sony', 199.99, 'Audífonos inalámbricos con cancelación de ruido')
        ");
        echo "✓ 6 productos de ejemplo insertados<br>";
    } else {
        echo "✓ Tabla ya contiene " . $resultado['count'] . " productos<br>";
    }
    
    // Mostrar los productos
    $stmt = $pdo->query("SELECT * FROM productos");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Productos en la base de datos:</h2>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Descripción</th></tr>";
    foreach ($productos as $p) {
        echo "<tr>";
        echo "<td>{$p['id']}</td>";
        echo "<td>{$p['nombre']}</td>";
        echo "<td>" . number_format($p['precio'], 2, ',', '.') . " COP</td>";
        echo "<td>{$p['descripcion']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    echo "<h2>✓ ¡Setup completado exitosamente!</h2>";
    echo "<p><a href='index.php'>Ir a la tienda</a></p>";
    
} catch (PDOException $e) {
    die("❌ Error: " . $e->getMessage());
}
?>
