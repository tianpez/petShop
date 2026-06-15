document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("busqueda");
    const btnBuscar = document.getElementById("btnBuscar");
    const grid = document.getElementById("productosGrid");
    const spinner = document.getElementById("spinner");

    function buscar() {
        const texto = input.value.trim();

        // Mostrar spinner
        spinner.style.display = "flex";
        grid.innerHTML = "";

       fetch(`index.php?controlador=ProductoPublic&accion=listarFiltroBusqueda&busqueda=${encodeURIComponent(texto)}`)

       

      

            .then(res => res.json())
            .then(data => {
                // Ocultar spinner
                spinner.style.display = "none";

                if (data.length === 0) {
                    grid.innerHTML = "<p>No se encontraron productos.</p>";
                    return;
                }

                data.forEach(item => {
                    const card = `
                        <div class="card-product">
                            <div class="card-img-wrap">
                                <img src="${item.imagen}" alt="${item.nombre}">
                            </div>

                            <div class="card-body">
                                <h3 class="card-title">${item.marca} <span>- ${item.nombre}</span></h3>
                                <p class="card-text">${item.descripcion}</p>

                                <div class="card-price">
                                    <span>${parseFloat(item.precio).toFixed(2)}</span><span>€</span>
                                </div>

                                <a class="add-to-favorite" data-id="${item.id}">
                                    <i class="fa-regular fa-heart"></i>
                                </a>

                                <form method="post" action="index.php?controlador=Carrito&accion=agregar" class="d-inline">
                                    <input type="hidden" name="id_producto" value="${item.id}">
                                    <input type="hidden" name="cantidad" value="1">
                                    <button type="submit" class="btn btn-outline-primary btn-sm">
                                        <i class="fa-solid fa-cart-plus"></i> Agregar al carrito
                                    </button>
                                </form>
                            </div>
                        </div>
                    `;

                    grid.insertAdjacentHTML("beforeend", card);
                });
            });
    }

    btnBuscar.addEventListener("click", buscar);

    input.addEventListener("keyup", (e) => {
        if (e.key === "Enter") buscar();
    });
});
