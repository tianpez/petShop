document.addEventListener('DOMContentLoaded', () => {

    const loginBtn   = document.getElementById('loginBtn');
    const logoutBtn  = document.getElementById('logoutBtn');
    const profileBtn = document.getElementById('profileBtn');
    const userLoggedIn = document.getElementById('id_usuario')?.value;

    const navLinks = document.querySelectorAll('.btn-menu');

    const isLogged =
        userLoggedIn &&
        userLoggedIn !== 'null' &&
        userLoggedIn !== 'undefined';

    /* ===== Mostrar / ocultar botones ===== */
    if (isLogged) {
        if (loginBtn) loginBtn.style.display = 'none';
        if (profileBtn) profileBtn.style.display = 'block';
        if (logoutBtn) logoutBtn.style.display = 'block';
    } else {
        if (loginBtn) loginBtn.style.display = 'block';
        if (profileBtn) profileBtn.style.display = 'none';
        if (logoutBtn) logoutBtn.style.display = 'none';
    }

    /* ===== Botón activo en el menú ===== */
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

    /// control de perfil desplegable si el usuario está logueado como user

    if (isLogged) {
        const profileMenu = document.getElementById('profileMenu');
        profileBtn.addEventListener('click', () => {
            profileMenu.classList.toggle('show');
        });

        // Actualizar contador del carrito
        updateCartCount();
    }

});

function updateCartCount() {
    fetch('api/carrito.php', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const cartCount = document.getElementById('cart-count');
            const count = data.count;
            if (count > 0) {
                cartCount.textContent = count;
                cartCount.style.display = 'inline';
            } else {
                cartCount.style.display = 'none';
            }
        }
    })
    .catch(error => {
        console.error('Error al obtener contador del carrito:', error);
    });
}
