document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("busqueda");
    const btnBuscar = document.getElementById("btnBuscar");
    const grid = document.getElementById("productosGrid");
    const spinner = document.getElementById("spinner");

    const filtroCategoria = document.getElementById("filtroCategoria");
    const filtroMarca = document.getElementById("filtroMarca");
    const filtroPrecio = document.getElementById("filtroPrecio");
    const precioSeleccionado = document.getElementById("precioSeleccionado");
    const btnReset = document.getElementById("btnResetFilters");

    // Inicializar visual del precio seleccionado con el valor actual del range (en caso de carga)
    const badge = document.getElementById('badgePrecio');

    function updateRangeBadge() {
        if (!filtroPrecio || !badge) return;
        const min = Number(filtroPrecio.min) || 0;
        const max = Number(filtroPrecio.max) || 1;
        const val = Number(filtroPrecio.value) || 0;
        const pct = (val - min) / (max - min);
        const wrap = filtroPrecio.closest('.range-wrap');
        const width = wrap ? wrap.clientWidth : filtroPrecio.clientWidth;
        const offset = Math.round(pct * width);
        badge.style.left = offset + 'px';
        badge.textContent = val + ' €';
    }

    if (filtroPrecio && precioSeleccionado) {
        const initialVal = filtroPrecio.value !== undefined ? filtroPrecio.value : filtroPrecio.max || '';
        precioSeleccionado.textContent = initialVal + ' €';
    }

    function renderItems(data) {
        grid.innerHTML = "";
        if (!data || data.length === 0) {
            grid.innerHTML = "<p>No se encontraron productos.</p>";
            return;
        }

        data.forEach(item => {
            const card = `
                <div class="card-product" data-marca="${item.marca}" data-categoria="${item.categoria}" data-categoria-id="${item.categoria_id}" data-precio="${item.precio}">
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
    }

    function buscar() {
        const texto = input.value.trim();
        const cat = filtroCategoria ? filtroCategoria.value : '';
        const marca = filtroMarca ? filtroMarca.value : '';
        const precio = filtroPrecio ? filtroPrecio.value : '';

        // Mostrar spinner y limpiar grid
        spinner.style.display = "flex";
        grid.innerHTML = "";

        // Construir URL con parámetros opcionales
        const params = new URLSearchParams();
        if (texto !== '') params.append('busqueda', texto);
        if (cat !== '') params.append('categoria', cat);
        if (marca !== '') params.append('marca', marca);
        if (precio !== '') params.append('precio_max', precio);

        fetch(`index.php?controlador=ProductoPublic&accion=listarFiltroBusqueda&${params.toString()}`)
            .then(res => res.json())
            .then(data => {
                spinner.style.display = "none";
                renderItems(data);
            })
            .catch(err => {
                spinner.style.display = "none";
                console.error('Error al obtener productos:', err);
                grid.innerHTML = "<p>Error al cargar productos.</p>";
            });
    }

    // Debounce helper
    function debounce(fn, wait) {
        let timer = null;
        return function(...args) {
            const ctx = this;
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(ctx, args), wait);
        };
    }

    const debouncedBuscar = debounce(buscar, 350); // 350ms debounce

    // Events
    if (btnBuscar) btnBuscar.addEventListener("click", buscar);
    // Live search with debounce while typing; Enter still triggers immediate search
    if (input) {
        input.addEventListener('input', debouncedBuscar);
        input.addEventListener('keyup', (e) => { if (e.key === 'Enter') buscar(); });
    }

    if (filtroCategoria) filtroCategoria.addEventListener('change', buscar);
    if (filtroMarca) filtroMarca.addEventListener('change', buscar);
    if (filtroPrecio) {
        filtroPrecio.addEventListener('input', (e) => {
            precioSeleccionado.textContent = `${e.target.value} €`;
            updateRangeBadge();
        });
        filtroPrecio.addEventListener('change', () => buscar());
    }

    // Recalcular badge al cambiar tamaño y al cargar
    window.addEventListener('resize', debounce(() => updateRangeBadge(), 120));
    updateRangeBadge();

    if (btnReset) {
        btnReset.addEventListener('click', (e) => {
            e.preventDefault();
            if (filtroCategoria) filtroCategoria.value = '';
            if (filtroMarca) filtroMarca.value = '';
            if (filtroPrecio) {
                filtroPrecio.value = filtroPrecio.max;
                precioSeleccionado.textContent = `${filtroPrecio.max} €`;
            }
            input.value = '';
            buscar();
        });
    }

});
