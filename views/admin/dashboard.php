<section class="admin-dashboard">
  <div class="container-fluid">
    <h2 class="mb-3">Dashboard - Panel Administrativo</h2>
 <div class="card shadow-lg border-0">
                <div class="card-body p-4">
    <!-- KPIs -->
    <div class="row g-3 mb-3">
      <div class="col-md-3">
        <a href="index.php?controlador=Usuario&accion=listarUsuariosAdmin" class="text-decoration-none">
          <div class="card p-3 div-dash">
            <div class="kpi" id="kpi-usuarios">—</div>
            <div class="kpi-sub">Usuarios registrados</div>
          </div>
        </a>
      </div>
      <div class="col-md-3">
        <a href="index.php?controlador=Pedido&accion=listarPedidosAdmin" class="text-decoration-none">
          <div class="card p-3 div-dash">
            <div class="kpi" id="kpi-pedidos">—</div>
            <div class="kpi-sub">Total pedidos</div>
          </div>
        </a>
      </div>
      <div class="col-md-3">
        <div class="card p-3 div-dash">
          <div class="kpi" id="kpi-ingresos">—</div>
          <div class="kpi-sub">Ingresos últimos 12 meses</div>
        </div>
      </div>
      <div class="col-md-3">
        <a href="index.php?controlador=ReservaServicio&accion=listarByDate" class="text-decoration-none">
          <div class="card p-3 div-dash">
            <div class="kpi" id="kpi-reservas">—</div>
            <div class="kpi-sub">Reservas próximas (30d)</div>
          </div>
        </a>
      </div>
    </div>

    <!-- Charts row -->
    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <div class="card p-3">
          <h6>Ingresos últimos 12 meses</h6>
          <div class="chart-wrap">
            <canvas id="chartIngresos"></canvas>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card p-3">
          <h6>Pedidos por estado</h6>
          <div class="chart-wrap">
            <canvas id="chartPedidosEstado"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-md-6">
        <div class="card p-3">
          <h6>Ventas por categoría</h6>
          <div class="chart-wrap">
            <canvas id="chartVentasCategoria"></canvas>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card p-3">
          <h6>Top productos vendidos</h6>
          <table class="table table-sm table-striped mb-0">
            <thead >
              <tr>
                <th>Producto</th>
                <th>Marca</th>
                <th class="text-end">Vendidos</th>
              </tr>
            </thead>
            <tbody id="tblTopProductos"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Stock bajo -->
    <div class="row g-3 mt-3">
      <div class="col-md-12">
        <div class="card p-3">
          <h6>Productos con stock bajo</h6>
          <table class="table table-sm table-striped table-small mb-0">
            <thead>
              <tr>
                <th>Nombre</th>
                <th>Marca</th>
                <th class="text-end">Stock</th>
              </tr>
            </thead>
            <tbody id="tblStockBajo"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Próximas reservas -->
    <div class="row g-3 mt-3">
      <div class="col-md-12">
        <div class="card p-3">
          <h6>Próximas reservas (30 días)</h6>
          <table class="table table-sm table-striped table-small mb-0">
            <thead>
              <tr>
                <th>Servicio

                </th>
                <th>Fecha Reserva</th>
                <th class="text-end">Estado</th>
              </tr>
            </thead>
            <tbody id="tblProximasReservas"></tbody>
          </table>
        </div>
      </div>
    </div>

                </div>
                </div>
</section>
<script defer src="assets/js/dashboard.js"></script>