document.addEventListener('DOMContentLoaded', function () {

    const id_usuario = document.querySelector('#id_usuario')?.value;

    // Interceptar formularios de agregar al carrito
    document.querySelectorAll('form[action*="Carrito"][action*="agregar"]').forEach(function (form) {
        form.addEventListener('submit', function (e) {

            // Si no hay usuario logueado, mostrar aviso con Swal
            if (!id_usuario || id_usuario === '' || id_usuario === 'null' || id_usuario === 'undefined') {
                e.preventDefault();

                Swal.fire({
                    title: "Iniciar sesión requerida",
                    text: "Para añadir productos al carrito debe iniciar sesión.",
                    icon: "info",
                    showCancelButton: true,
                    confirmButtonText: "Iniciar sesión",
                    cancelButtonText: "Seguir navegando",
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#aaa",
                    background: "#fff",
                    color: "#333"
                }).then(function (result) {
                    if (result.isConfirmed) {
                        window.location.href = "index.php?controlador=App&accion=login";
                    }
                });
            }
            // Si hay usuario logueado, el formulario se envía normalmente

        });
    });

});
