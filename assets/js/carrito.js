// JavaScript para el carrito
document.addEventListener('DOMContentLoaded', function() {



document.querySelectorAll('[data-add="btn-AddtoCart"]').forEach(btn => {

    btn.addEventListener('click', function () {

        const id_producto = this.dataset.id;
        const btnElement = this;

        // ********************************
        // 2. VERIFICAR SESIÓN INICIADA
        // ********************************
        if (!id_usuario || id_usuario === 'null' || id_usuario === 'undefined') {
            Swal.fire({
                title: "Iniciar sesión requerida",
                text: "Para añadir productos a favoritos debe iniciar sesión.",
                icon: "info",
                showCancelButton: true,
                confirmButtonText: "Iniciar sesión",
                cancelButtonText: "Seguir navegando",
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#aaa",
                quitButtonColor: "#aaa",
                background: "#fff",
                color: "#333"
            }).then(result => {
                if (result.isConfirmed) {
                    window.location.href = "index.php?controlador=App&accion=login";
                }
            });

            return; // Detenemos aquí → No animaciones, no fetch
        }

    });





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


    });
});