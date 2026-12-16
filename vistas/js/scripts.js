window.addEventListener("DOMContentLoaded", () => {
  const sidebarToggle = document.getElementById("sidebarToggle");
  const menuLateral = document.getElementById("menuLateral");

  if (sidebarToggle && menuLateral) {
    sidebarToggle.addEventListener("click", () => {
      if (window.innerWidth >= 992) {
        menuLateral.classList.toggle("d-lg-none");
      }
    });
  }

  // Todas las tablas con clase "tabla-datos" se vuelven paginables y buscables
  if (window.simpleDatatables) {
    document.querySelectorAll(".tabla-datos").forEach((tabla) => {
      new simpleDatatables.DataTable(tabla, {
        perPage: 10,
        perPageSelect: [10, 25, 50],
        labels: {
          placeholder: "Buscar...",
          perPage: "registros por página",
          noRows: "No hay registros",
          noResults: "Sin resultados para la búsqueda",
          info: "Mostrando {start} a {end} de {rows} registros",
        },
      });
    });
  }
});
