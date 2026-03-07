// ---------------------------------------------------
// Helper functions
// ---------------------------------------------------
const fmtMoney = v => v === null ? '—' : Number(v).toLocaleString('es-ES', { style: 'currency', currency: 'EUR' });
const fmtInt = v => v === null ? '0' : Number(v).toLocaleString('es-ES');

// Función para hacer fetch seguro y manejar errores
async function safeFetch(url) {
    try {
        const res = await fetch(url, { credentials: 'same-origin' });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const text = await res.text();
        try {
            return JSON.parse(text);
        } catch {
            console.error('JSON inválido recibido:', text);
            return null;
        }
    } catch (err) {
        console.error('Fetch falló:', err);
        return null;
    }
}
// ---------------------------------------------------
// Cargar KPIs principales
// ---------------------------------------------------
async function loadKpi() {
    const u = await safeFetch('api/total_usuarios.php');
    
    document.getElementById('kpi-usuarios').textContent = u?.total_usuarios ?? '0';

    const p = await safeFetch('api/pedidos_estado.php') ?? [];
    const totalPedidos = p.reduce((s, it) => s + Number(it.cantidad || 0), 0);
    document.getElementById('kpi-pedidos').textContent = fmtInt(totalPedidos);

    const ingresosData = await safeFetch('api/ingresos_12m.php') ?? [];
    const sumaIngresos = ingresosData.reduce((s, i) => s + Number(i.ingresos || 0), 0);
    document.getElementById('kpi-ingresos').textContent = fmtMoney(sumaIngresos);

    const reservas = await safeFetch('api/reservas_proximas.php') ?? [];
    console.log(reservas);
    const totalReservas = reservas.reduce((s, it) => s + Number(it.cantidad || 0), 0);
    document.getElementById('kpi-reservas').textContent = fmtInt(totalReservas);
   
    //hacer que este elemento sea clickeable y lleve a la página de reservas
   

    return ingresosData; // Reutilizamos para gráfico de ingresos
}

// ---------------------------------------------------
// Chart helpers
// ---------------------------------------------------
let chartIngresos, chartPedidosEstado, chartVentasCategoria;

async function loadIngresosChart(ingresosData) {
    const labels = ingresosData.map(x => x.year_month);
    const values = ingresosData.map(x => Number(x.ingresos || 0));
    const ctx = document.getElementById('chartIngresos');
    if (chartIngresos) chartIngresos.destroy();
    chartIngresos = new Chart(ctx, {
        type: 'line',
        data: { labels, datasets: [{ label: 'Ingresos', data: values, tension: 0.25, fill: true }] },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
}


// ---------------------------------------------------
// Carga pedidos por estado
// ---------------------------------------------------

async function loadPedidosEstadoChart() {
    const data = await safeFetch('api/pedidos_estado.php') ?? [];
    const labels = data.map(x => x.estado);
    const values = data.map(x => Number(x.cantidad || 0));
    const ctx = document.getElementById('chartPedidosEstado');
    if (chartPedidosEstado) chartPedidosEstado.destroy();
    chartPedidosEstado = new Chart(ctx, {
        type: 'pie',
        data: { labels, datasets: [{ data: values }] },
        options: { responsive: true }
    });
}

// ---------------------------------------------------
// Carga ventas por categoría
// ---------------------------------------------------

async function loadVentasCategoriaChart() {
    const data = await safeFetch('api/ventas_por_categoria.php') ?? [];
    const labels = data.map(x => x.categoria);
    const values = data.map(x => Number(x.ventas || 0));
    const ctx = document.getElementById('chartVentasCategoria');
    if (chartVentasCategoria) chartVentasCategoria.destroy();
    chartVentasCategoria = new Chart(ctx, {
        type: 'bar',
        data: { labels, datasets: [{ label: 'Ventas', data: values }] },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
}

// ---------------------------------------------------
// Tablas
// ---------------------------------------------------

// ---------------------------------------------------
// Carga top productos vendidos
// ---------------------------------------------------
async function loadTopProductos() {
    const data = await safeFetch('api/top_productos.php') ?? [];
    const tbody = document.getElementById('tblTopProductos');
    tbody.innerHTML = '';
    data.forEach(row => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${row.nombre}</td>
            <td>${row.marca}</td>
            <td class="text-end">${fmtInt(row.total_vendido)}</td>`;
        tbody.appendChild(tr);
    });
}


// ---------------------------------------------------
// Carga productos con stock bajo <  5
// ---------------------------------------------------

// async function loadStockBajo(threshold = 5)
async function loadStockBajo(threshold = 10){
    const data = await safeFetch(`api/stock_bajo.php?t=${threshold}`) ?? [];
    const tbody = document.getElementById('tblStockBajo');
    tbody.innerHTML = '';
    data.forEach(row => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            
            <td>${row.nombre}</td>
            <td>${row.marca}</td>
            <td>${row.identificador}</td>
            <td class="text-end">${fmtInt(row.stock)}</td>`;
        tbody.appendChild(tr);
    });
}

// ---------------------------------------------------
// Carga próximas reservas
// ---------------------------------------------------

async function loadProximasReservas() {
    const data = await safeFetch('api/reservas_proximas.php') ?? [];
    const tbody = document.getElementById('tblProximasReservas');
    tbody.innerHTML = '';
    data.forEach(row => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${row.nombre_servicio}</td>
            <td>${new Date(row.fecha_inicio).toLocaleDateString('es-ES')}<br>${row.fecha_inicio.split(' ')[1]}</td>
            <td>${row.estado}</td>`;
            if (row.estado === 'confirmada') {// si la reserva está confirmada mostrar en verde, si está pendiente en naranja, si está cancelada en rojo
                tr.querySelector('td:last-child').classList.add('text-success');
            } else if (row.estado === 'pendiente') {
                tr.querySelector('td:last-child').classList.add('text-warning');
            } else if (row.estado === 'cancelada') {
                tr.querySelector('td:last-child').classList.add('text-danger');
            }
        tbody.appendChild(tr);
    });
}

// ---------------------------------------------------
// Inicialización del dashboard
// ---------------------------------------------------
async function initDashboard() {
    const ingresosData = await loadKpi();
    await Promise.all([
        loadIngresosChart(ingresosData),
        loadPedidosEstadoChart(),
        loadVentasCategoriaChart(),
        loadTopProductos(),
        loadStockBajo(),
        loadProximasReservas()
    ]);
}

// ---------------------------------------------------
// Ejecutar
// ---------------------------------------------------
initDashboard();



// Opcional: refrescar cada 5 minutos
// setInterval(initDashboard, 1000 * 60 * 5);
