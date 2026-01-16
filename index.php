<?php include 'products.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ropex - Tienda de Ropa</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Bienvenido a Ropex</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="catalog.php">Catálogo</a>
            <a href="cart.php">Carrito</a>
        </nav>
    </header>
    <main>
        <h2>Productos Destacados</h2>
        <div class="products">
            <?php
            $featured = array_slice($products, 0, 3, true); // Muestra los primeros 3
            foreach ($featured as $id => $product) {
                echo "<div class='product'>
                        <img src='{$product['image']}' alt='{$product['name']}'>
                        <h3>{$product['name']}</h3>
                        <p>{$product['price']}€</p>
                        <a href='product.php?id={$id}'>Ver Detalles</a>
                      </div>";
            }
            ?>
        </div>
    </main>
    <footer>
        <p>&copy; 2023 Ropex. Todos los derechos reservados.</p>
    </footer>
    <script src="scripts.js"></script>
</body>
</html>