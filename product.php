<?php include 'products.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Producto - Ropex</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Ropex - Detalles del Producto</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="catalog.php">Catálogo</a>
            <a href="cart.php">Carrito</a>
        </nav>
    </header>
    <main>
        <?php
        if (isset($_GET['id']) && isset($products[$_GET['id']])) {
            $id = $_GET['id'];
            $product = $products[$id];
            echo "<div class='product-detail'>
                    <img src='{$product['image']}' alt='{$product['name']}'>
                    <h2>{$product['name']}</h2>
                    <p>{$product['description']}</p>
                    <p>Precio: {$product['price']}€</p>
                    <button onclick='addToCart({$id})'>Agregar al Carrito</button>
                  </div>";
        } else {
            echo "<p>Producto no encontrado.</p>";
        }
        ?>
    </main>
    <footer>
        <p>&copy; 2023 Ropex. Todos los derechos reservados.</p>
    </footer>
    <script src="scripts.js"></script>
</body>
</html>