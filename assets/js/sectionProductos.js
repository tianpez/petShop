document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("busqueda");
    const grid = document.getElementById("productos-grid");



    // Render dinámico del grid
    function renderProductos(lista) {
        grid.innerHTML = "";

        if (lista.length === 0) {
            grid.innerHTML = "<p>No se encontraron productos.</p>";
            return;
        }

        lista.forEach(item => {
            if (item.activo != 1) return;

            const card = document.createElement("div");
            card.classList.add("card-product");

            card.innerHTML = `
                <div class="card-img-wrap">
                    <img src="${imgProductoJS(item)}" alt="${item.nombre}">
                </div>

                <div class="card-body">
                    <h3 class="card-title">
                        ${item.marca} <span> - ${item.nombre}</span>
                    </h3>

                    <p class="card-text">${item.descripcion}</p>

                    <div class="card-price">
                        <span>${parseFloat(item.precio).toFixed(2)}</span><span>€</span>
                    </div>

                    <a class="add-to-favorite" data-id="${item.id_producto}">
                        <i class="fa-regular fa-heart"></i>
                    </a>

                    <form method="post" action="index.php?controlador=Carrito&accion=agregar" class="d-inline">
                        <input type="hidden" name="id_producto" value="${item.id_producto}">
                        <input type="hidden" name="cantidad" value="1">
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            <i class="fa-solid fa-cart-plus"></i> Agregar al carrito
                        </button>
                    </form>
                </div>
            `;

            grid.appendChild(card);
        });
    }

    // Evento de búsqueda en tiempo real
    input.addEventListener("input", () => {
        const texto = input.value.trim();

        fetch(`index.php?controlador=ProductoAuto&accion=listarFiltroBusqueda&busqueda=${encodeURIComponent(texto)}`)
            .then(res => res.json())
            .then(data => renderProductos(data))
            .catch(err => console.error("Error en búsqueda:", err));
    });
});
