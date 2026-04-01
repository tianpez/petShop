// JavaScript para el carrito
document.addEventListener('DOMContentLoaded', function() {
    // Función para añadir producto al carrito
    function addToCart(idProducto, cantidad = 1) {
        fetch('controllers/CarritoController.php?action=add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id_producto=' + idProducto + '&cantidad=' + cantidad
        })
        .then(response => response.text())
        .then(data => {
            alert(data); // Mostrar mensaje
            // Opcional: actualizar contador del carrito
            updateCartCount();
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // Función para actualizar contador (si hay)
    function updateCartCount() {
        // Aquí podrías hacer otra petición para obtener el número de items
        // Por simplicidad, no lo implemento
    }

    // Ejemplo: añadir event listeners a botones
    // Asumiendo que hay botones con clase 'add-to-cart'
    const addButtons = document.querySelectorAll('.add-to-cart');
    addButtons.forEach(button => {
        button.addEventListener('click', function() {
            const idProducto = this.getAttribute('data-id');
            addToCart(idProducto);
        });
    });
});