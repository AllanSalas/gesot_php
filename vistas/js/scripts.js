window.addEventListener('DOMContentLoaded', () => {
    // Ocultar o mostrar el menú en escritorio
    const boton = document.getElementById('sidebarToggle');
    const menu = document.getElementById('columnaMenu');
    if (boton && menu) {
        boton.addEventListener('click', () => menu.classList.toggle('d-lg-none'));
    }

    // Buscador de la tabla
    const buscador = document.getElementById('buscarTabla');
    if (buscador) {
        buscador.addEventListener('input', () => {
            const texto = buscador.value.toLowerCase();
            document.querySelectorAll('#tablaDatos tbody tr').forEach(fila => {
                fila.classList.toggle('d-none', !fila.textContent.toLowerCase().includes(texto));
            });
        });
    }
});
