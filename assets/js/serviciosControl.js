document.addEventListener('DOMContentLoaded', () => {

    const cards = document.querySelectorAll('.servicio-card');
    const hiddenInput = document.getElementById('servicioSeleccionado');

    let selectedCard = null;

    cards.forEach(card => {
        card.addEventListener('click', () => {

            const servicioId = card.dataset.servicioId;

            // Si hay uno seleccionado y clicas otro → cambiar selección
            if (selectedCard && selectedCard !== card) {
                resetCards();
            }

            // Seleccionar
            selectedCard = card;
            hiddenInput.value = servicioId;

            card.classList.add('selected');

            // Ocultar los demás
            cards.forEach(c => {
                if (c !== card) {
                    c.classList.add('hidden');
                }
            });
        });
    });

    function resetCards() {
        selectedCard = null;
        hiddenInput.value = '';

        cards.forEach(c => {
            c.classList.remove('selected', 'hidden');
        });
    }
});
