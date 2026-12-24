function mostrarAviso(mensaje, tipo = "success") {
  Swal.fire({
    toast: true,
    position: "top-end",
    icon: tipo,
    title: mensaje,
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
  });
}

function mostrarAviso22(mensaje, tipo = "success") {
  // 1. Contenedor en la esquina (se crea una sola vez)
  let contenedor = document.getElementById("avisos");
  if (!contenedor) {
    contenedor = document.createElement("div");
    contenedor.id = "avisos";
    contenedor.className = "toast-container position-fixed top-0 end-0 p-3";
    document.body.append(contenedor);
  }

  // 2. Icono según el tipo
  const iconos = {
    success: "bi-check-circle-fill text-success",
    error: "bi-x-circle-fill text-danger",
  };

  // 3. Armar el toast
  const toast = document.createElement("div");
  toast.className = "toast border-0 shadow";
  toast.setAttribute("role", "alert");
  toast.innerHTML = `
    <div class="toast-body d-flex align-items-center gap-2">
      <i class="bi ${iconos[tipo] ?? "bi-info-circle-fill text-primary"} fs-5"></i>
      <span class="flex-grow-1"></span>
      <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Cerrar"></button>
    </div>`;
  toast.querySelector("span").textContent = mensaje; // textContent evita inyectar HTML

  // 4. Mostrar y limpiar al cerrarse
  contenedor.append(toast);
  toast.addEventListener("hidden.bs.toast", () => toast.remove());
  new bootstrap.Toast(toast, { delay: 3500 }).show();
}