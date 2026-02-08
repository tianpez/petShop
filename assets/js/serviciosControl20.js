document.addEventListener('DOMContentLoaded', () => {

    const selects = document.querySelectorAll('.select-servicio');

    selects.forEach(select => {

        select.addEventListener('change', () => {

            // ¿Este select tiene un servicio seleccionado?
            const hasValue = select.value !== '';

            selects.forEach(otherSelect => {

                // Si uno está seleccionado, deshabilitamos los demás
                if (hasValue && otherSelect !== select) {
                    otherSelect.disabled = true;
                }

                // Si se vuelve al placeholder, reactivamos todos
                if (!hasValue) {
                    otherSelect.disabled = false;
                }
            });
        });
    });
});
