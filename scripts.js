function addToCart(id) {
    fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'add=1&id=' + id
    }).then(() => alert('Producto agregado al carrito'));
}