function enviar_formulario_ajax(e) {
  e.preventDefault();

  let data = new FormData(this);
  let method = this.getAttribute("method");
  let action = this.getAttribute("action");
  let tipo = this.getAttribute("data-form");

  let encabezados = new Headers();

  let config = {
    method: method,
    headers: encabezados,
    mode: "cors",
    cache: "no-cache",
    body: data,
  };

  let texto_alerta;

  if (tipo === "save") {
    texto_alerta = "Los datos quedaran guardados en el sistema";
  } else if (tipo === "delete") {
    texto_alerta = "Los datos serán eliminados completamente del sistema";
  } else if (tipo === "update") {
    texto_alerta = "Los datos del sistema serán actualizados";
  } else if (tipo === "search") {
    texto_alerta =
      "Se eliminará el término de búsqueda y tendrás que escribir uno nuevo";
  } else if (tipo === "loans") {
    texto_alerta =
      "Desea remover los datos seleccionados para préstamos o reservaciones";
  } else if (tipo === "bloquear") {
    texto_alerta = "Desea bloquear este usuario";
  } else if (tipo === "desbloquear") {
    texto_alerta = "Desea desbloquear este usuario";
  } else if (tipo === "rechazar") {
    texto_alerta = "Desea rechazar este trabajo";
  } else if (tipo === "finalizar") {
    texto_alerta = "Desea finalizar este trabajo";
  } else {
    texto_alerta = "Quieres realizar la operación solicitada";
  }

  Swal.fire({
    title: "¿Estás seguro?",
    text: texto_alerta,
    type: "question",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Aceptar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.value) {
      fetch(action, config)
        .then((respuesta) => respuesta.json())
        .then((respuesta) => {
          return alertas_ajax(respuesta);
        });
    }
  });
}

document.addEventListener("submit", (e) => {
  const formulario = e.target.closest(".FormularioAjax");
  if (formulario) {
    enviar_formulario_ajax.call(formulario, e);
  }
});

function alertas_ajax(alerta) {
  if (alerta.Alerta === "simple") {
    Swal.fire({
      title: alerta.Titulo,
      text: alerta.Texto,
      icon: alerta.Tipo,
      confirmButtonText: "Aceptar",
    });
  } else if (alerta.Alerta === "recargar") {
    Swal.fire({
      title: alerta.Titulo,
      text: alerta.Texto,
      icon: alerta.Tipo,
      confirmButtonText: "Aceptar",
    }).then((result) => {
      if (result.value) {
        location.reload();
      }
    });
  } else if (alerta.Alerta === "limpiar") {
    Swal.fire({
      title: alerta.Titulo,
      text: alerta.Texto,
      icon: alerta.Tipo,
      confirmButtonText: "Aceptar",
    }).then((result) => {
      if (result.value) {
        document.querySelector(".FormularioAjax").reset();
      }
    });
  } else if (alerta.Alerta === "redireccionar") {
    window.location.href = alerta.URL;
  }
}
