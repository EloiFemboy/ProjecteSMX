document.addEventListener("DOMContentLoaded", () => {
    // Captura de los elementos HTML clave
    const modal = document.getElementById("modalSubir");
    const btnAbrir = document.getElementById("btnAbrir");
    const btnCerrar = document.getElementById("btnCerrar");

    // 1. Mostrar la ventana emergente al hacer clic en '+ Publicar'
    btnAbrir.addEventListener("click", () => {
        modal.style.display = "flex";
    });

    // 2. Ocultar la ventana emergente al pulsar sobre la 'X'
    btnCerrar.addEventListener("click", () => {
        modal.style.display = "none";
    });

    // 3. Ocultar la ventana si el usuario hace clic en el fondo oscuro difuminado
    window.addEventListener("click", (evento) => {
        if (evento.target === modal) {
            modal.style.display = "none";
        }
    });
});