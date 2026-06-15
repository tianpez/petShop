document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("busqueda");
    const grid = document.getElementById("productos-grid");

    // Si la pagina no tiene buscador/grid, no hacemos nada (el script se
    // carga en el footer comun, pero solo actua donde existen estos elementos).
    if (!input || !grid) return;

    let temporizador = null;

    // Evita inyeccion de HTML al pintar datos que vienen del servidor.
    function escapar(valor) {
        return String(valor ?? "")
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;");
    }

    function pintar(data) {
        if (!Array.isArray(data) || data.length === 0) {
            grid.innerHTML = "<p>No se encontraron productos.</p>";
            return;
        }

        grid.innerHTML = data.map(item => `
            <div class="card-product">
                <div class="card-img-wrap">
                    <img src="${escapar(item.imagen)}" alt="${escapar(item.nombre)}">
                </div>
                <div class="card-body">
                    <h3 class="card-title">
                        ${escapar(item.marca)}<span> - ${escapar(item.nombre)}</span>
                    </h3>
                    <p class="card-text">${escapar(item.descripcion)}</p>
                    <div class="card-price">
                        <span>${parseFloat(item.precio).toFixed(2)}</span><span>€</span>
                    </div>
                    <a class="add-to-favorite" data-id="${escapar(item.id)}">
                        <i class="fa-regular fa-heart"></i>
                    </a>
                    <form method="post" action="index.php?controlador=Carrito&accion=agregar" class="d-inline">
                        <input type="hidden" name="id_producto" value="${escapar(item.id)}">
                        <input type="hidden" name="cantidad" value="1">
                        <button type="submit" class="btn btn-outline-primary btn-sm" data-add="btn-AddtoCart">
                            <i class="fa-solid fa-cart-plus"></i> Agregar al carrito
                        </button>
                    </form>
                </div>
            </div>
        `).join("");
    }

    function buscar() {
        const texto = input.value.trim();
        const url = `index.php?controlador=ProductoPublic&accion=listarFiltroBusqueda&busqueda=${encodeURIComponent(texto)}`;

        fetch(url)
            .then(res => res.json())
            .then(pintar)
            .catch(() => {
                grid.innerHTML = "<p>Error al buscar productos. Intentalo de nuevo.</p>";
            });
    }

    // Busqueda en vivo: esperamos a que el usuario deje de teclear (300 ms).
    input.addEventListener("input", () => {
        clearTimeout(temporizador);
        temporizador = setTimeout(buscar, 300);
    });

    // Y tambien al pulsar Enter, sin esperar.
    input.addEventListener("keyup", (e) => {
        if (e.key === "Enter") {
            clearTimeout(temporizador);
            buscar();
        }
    });
});
