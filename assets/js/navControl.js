document.addEventListener('DOMContentLoaded', () => {

    const loginBtn     = document.getElementById('loginBtn');
    const logoutBtn    = document.getElementById('logoutBtn');
    const profileMenu  = document.getElementById('profileMenu'); // UL del dropdown
    const userRole     = document.getElementById('id_usuario')?.value; // admin | user | null

    const navLinks = document.querySelectorAll('.btn-menu');

    const isLogged = userRole && userRole !== 'null' && userRole !== 'undefined';

    /* ============================================================
       MOSTRAR / OCULTAR ELEMENTOS SEGÚN ROL
    ============================================================ */
    switch (userRole) {

        case 'admin':
        case 'user':
            if (loginBtn)   loginBtn.style.display = 'none';
            if (profileMenu) profileMenu.parentElement.style.display = 'block'; // muestra dropdown
            if (logoutBtn)  logoutBtn.style.display = 'block';
        break;

        default: // No logueado
            if (loginBtn)   loginBtn.style.display = 'block';
            if (profileMenu) profileMenu.parentElement.style.display = 'none'; // oculta dropdown
            if (logoutBtn)  logoutBtn.style.display = 'none';
        break;
    }
    /* ============================================================
       LOGOUT: limpiar token + sweet alert
    ============================================================ */
    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            localStorage.removeItem('token');
            Swal.fire({
                icon: 'success',
                title: 'Sesión cerrada',
                text: 'Has cerrado sesión correctamente.',
                timer: 2000,
                showConfirmButton: false
            });
        });
    }
    /* ============================================================
       MARCAR LINK ACTIVO
    ============================================================ */
    const currentPath = window.location.pathname + window.location.search;

    navLinks.forEach(link => {
        const linkUrl = new URL(link.href);
        const linkPath = linkUrl.pathname + linkUrl.search;

        if (currentPath === linkPath) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });

    /* ============================================================
       CARRITO SOLO SI ESTÁ LOGUEADO
    ============================================================ */
    if (isLogged) {
        updateCartCount();
    }



});