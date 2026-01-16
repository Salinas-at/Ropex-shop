<?php
session_start();
include 'products.php';
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (isset($_POST['add'])) {
    $id = $_POST['id'];
    $_SESSION['cart'][] = $id;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito - Ropex</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Ropex - Carrito</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="catalog.php">Catálogo</a>
            <a href="cart.php">Carrito</a>
        </nav>
    </header>
    <main>
        <h2>Tu Carrito</h2>
        <ul>
            <?php
            $total = 0;
            foreach ($_SESSION['cart'] as $id) {
                if (isset($products[$id])) {
                    $product = $products[$id];
                    echo "<li>{$product['name']} - {$product['price']}€</li>";
                    $total += $product['price'];
                }
            }
            echo "<p>Total: {$total}€</p>";
            ?>
        </ul>
        <a href="checkout.php">Proceder al Checkout</a>
    </main>
    <footer>
        <p>&copy; 2023 Ropex. Todos los derechos reservados.</p>
    </footer>
</body>
</html>