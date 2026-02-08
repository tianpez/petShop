document.addEventListener('DOMContentLoaded', function () {
// ===========================
// SLIDER DE PROMOCIONES
// ===========================

document.querySelectorAll(".banner-promo .banner").forEach(banner => {
    banner.addEventListener("mousedown", () => {
        banner.style.transform = "scale(1)";
    });
    banner.addEventListener("mouseup", () => {
        banner.style.transform = "scale(1)";
    });
    banner.addEventListener("mouseleave", () => {
        banner.style.transform = "scale(1)";
    });
});

});
