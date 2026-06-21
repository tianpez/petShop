
document.addEventListener('DOMContentLoaded', function () {

    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        locale: 'es',
        selectable: true,

        dateClick: function(info) {
            cargarCitasDelDia(info.dateStr);
        }
    });

    calendar.render();


function cargarCitasDelDia(fecha) {

    fetch("index.php?controlador=ReservaServicios&accion=listarByDate&fecha=" + fecha)
        .then(response => response.json())
        .then(data => {

            let contenedor = document.getElementById("lista-citas");
            contenedor.innerHTML = "";

            if (data.length === 0) {
                contenedor.innerHTML = "<p class='text-muted'>No hay citas para este día.</p>";
                return;
            }

            data.forEach(item => {
                contenedor.innerHTML += `
                    <div class="card mb-2">
                        <div class="card-body">
                            <h5 class="card-title">${item.servicio}</h5>
                            <p class="card-text">
                                <strong>Mascota:</strong> ${item.mascota ?? 'Sin mascota'}<br>
                                <strong>Usuario:</strong> ${item.usuario}<br>
                                <strong>Inicio:</strong> ${item.fecha_inicio}<br>
                                <strong>Fin:</strong> ${item.fecha_fin ?? '---'}<br>
                                <strong>Estado:</strong> ${item.estado}
                            </p>
                        </div>
                    </div>
                `;
            });

        });
}

});