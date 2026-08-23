document.addEventListener('DOMContentLoaded', () => {

    const cards = document.querySelectorAll('.servicio-card');
    const hiddenInput = document.getElementById('servicioSeleccionado');

    // Detectar si el usuario está logueado leyendo el rol inyectado en header (valor 'null' si no hay sesión)
    const roleInput = document.getElementById('id_usuario');
    const role = roleInput ? roleInput.value : null;
    const loggedIn = role && role !== 'null';

    let selectedCard = null;

    // Si está logueado, mantener la funcionalidad de selección de tarjeta
    if (loggedIn) {
        cards.forEach(card => {
            card.addEventListener('click', () => {

                const servicioId = card.dataset.servicioId;

                // Si hay uno seleccionado y clicas otro → cambiar selección
                if (selectedCard && selectedCard !== card) {
                    resetCards();
                }

                // Seleccionar
                selectedCard = card;
                if (hiddenInput) hiddenInput.value = servicioId;

                card.classList.add('selected');

                // Ocultar los demás
                cards.forEach(c => {
                    if (c !== card) {
                        c.classList.add('hidden');
                    }
                });
            });
        });
    } else {
        // Si NO está logueado, interceptar clicks en las tarjetas y mostrar SweetAlert
        cards.forEach(card => {
            card.addEventListener('click', (e) => {
                // Evitar que otras acciones (como selección) ocurran
                e.preventDefault();
                e.stopPropagation();

                if (typeof Swal === 'undefined') {
                    // Fallback a alert si SweetAlert no está disponible
                    // OK = Login, Cancel = Registrarse
                    if (confirm('Debes iniciar sesión o registrarte para contratar un servicio. Pulsa Aceptar para ir a Login o Cancelar para registrarte.')) {
                        window.location.href = 'index.php?controlador=App&accion=login';
                    } else {
                        window.location.href = 'index.php?controlador=App&accion=registro';
                    }
                    return;
                }

                Swal.fire({
                    title: 'Registro requerido',
                    text: 'Debes iniciar sesión o registrarte para contratar un servicio.',
                    icon: 'warning',
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    denyButtonText: 'Registrarse',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'index.php?controlador=App&accion=login';
                    } else if (result.isDenied) {
                        window.location.href = 'index.php?controlador=App&accion=registro';
                    }
                });
            });
        });

        // Además, interceptar intentos de envío de formularios que agregan servicios al carrito
        document.querySelectorAll('form[action*="agregarServicio"]').forEach(form => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                e.stopPropagation();

                if (typeof Swal === 'undefined') {
                    // Fallback a alert si SweetAlert no está disponible
                    // OK = Login, Cancel = Registrarse
                    if (confirm('Debes iniciar sesión o registrarte para contratar un servicio. Pulsa Aceptar para ir a Login o Cancelar para registrarte.')) {
                        window.location.href = 'index.php?controlador=App&accion=login';
                    } else {
                        window.location.href = 'index.php?controlador=App&accion=registro';
                    }
                    return;
                }

                Swal.fire({
                    title: 'Registro requerido',
                    text: 'Debes iniciar sesión o registrarte para contratar un servicio.',
                    icon: 'warning',
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    denyButtonText: 'Registrarse',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'index.php?controlador=App&accion=login';
                    } else if (result.isDenied) {
                        window.location.href = 'index.php?controlador=App&accion=registro';
                    }
                });
            });
        });
    }

    function resetCards() {
        selectedCard = null;
        if (hiddenInput) hiddenInput.value = '';

        cards.forEach(c => {
            c.classList.remove('selected', 'hidden');
        });
    }

    // ========= Filtrado dinámico por categoría ==========
    const filterButtons = document.querySelectorAll('.filter-cat-btn');
    const btnMostrarTodas = document.getElementById('btnMostrarTodas');
    const categoriaBloques = document.querySelectorAll('.categoria-bloque');

    if (filterButtons.length && categoriaBloques.length) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                // evitar navegación por defecto (el enlace sigue funcionando si JS está desactivado)
                e.preventDefault();
                const id = btn.dataset.catId;
                if (!id) return;

                categoriaBloques.forEach(b => {
                    if (b.id === 'cat-' + id) {
                        b.classList.remove('d-none');
                        // desplazar hasta la categoría seleccionada
                        b.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    } else {
                        b.classList.add('d-none');
                    }
                });
            });
        });
    }

    if (btnMostrarTodas) {
        btnMostrarTodas.addEventListener('click', (e) => {
            e.preventDefault();
            categoriaBloques.forEach(b => b.classList.remove('d-none'));
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

});
