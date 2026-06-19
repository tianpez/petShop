document.addEventListener('DOMContentLoaded', function () {

    // ===========================
    // ID USUARIO DESDE LA VISTA
    // ===========================
    const id_usuario = document.querySelector('#id_usuario')?.value;

    // ===========================
    // BOTONES DE FAVORITO
    // ===========================
    // Delegacion: un unico listener en el documento. Asi funciona tanto con
    // las tarjetas iniciales como con las que pinta la busqueda dinamicamente.
    document.addEventListener('click', function (evento) {

        const btnElement = evento.target.closest('.add-to-favorite');
       
        if (!btnElement) return;

        const id_producto = btnElement.dataset.id;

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

    

        // ********************************
        // 3. ANIMACIÓN DEL BOTÓN DE FAVORITO
        // ********************************
        btnElement.disabled = true;
        btnElement.classList.add('favorite-loading');

        setTimeout(() => {
            btnElement.classList.remove('favorite-loading');
            btnElement.classList.add('favorite-active');
        }, 500);

        // ********************************
        // 4. ENVIAR FAVORITO AL SERVIDOR
        // ********************************
        fetch('index.php?controlador=Favorito&accion=AgregarFavorito', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json;charset=utf-8'
            },
            body: JSON.stringify({
                id_producto: id_producto,
                id_usuario: id_usuario
            })
        })
            .then(response => response.json())
            .then(data => {

                if (data.success) {
                    Swal.fire({
                        title: "Añadido",
                        text: "El producto se ha añadido a tus favoritos.",
                        icon: "success",
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: data.message,
                        icon: "error"
                    });

                    // Deshacer el estado del botón si hubo error
                    btnElement.disabled = false;
                    btnElement.classList.remove('favorite-active');
                }

            })
            .catch(() => {
                Swal.fire({
                    title: "Error",
                    text: "No se pudo procesar tu solicitud.",
                    icon: "error"
                });

                // Restaurar botón en caso de error general
                btnElement.disabled = false;
                btnElement.classList.remove('favorite-active');
            });

    });

});
