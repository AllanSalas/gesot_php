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

  // Buscador de la tabla
  const buscador = document.getElementById("buscarTabla");
  if (buscador) {
    buscador.addEventListener("input", () => {
      const texto = buscador.value.toLowerCase();
      document.querySelectorAll("#tablaDatos tbody tr").forEach((fila) => {
        fila.classList.toggle(
          "d-none",
          !fila.textContent.toLowerCase().includes(texto),
        );
      });
    });
  }
});
