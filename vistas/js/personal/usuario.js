//precargar los select
document.addEventListener("DOMContentLoaded", () => {
  // Referencias a los controles del formulario (selects de ubicación e inputs de jefatura)
  const selPlanta = document.getElementById("plantaId");
  const selGrupo = document.getElementById("grupoId");
  const inputNombreJefe = document.getElementById("nameJefe");
  const inputIdJefe = document.getElementById("idJefe");

  // Si la vista actual no tiene planta o grupo, no ejecutamos nada
  if (!selPlanta || !selGrupo) return;

  // Lista de grupos serializada desde PHP en data-grupos
  const grupos = JSON.parse(selGrupo.dataset.grupos || "[]");

  // Limpia nombre e ID de jefatura para evitar datos residuales
  const limpiarJefatura = () => {
    if (inputNombreJefe) inputNombreJefe.value = "";
    if (inputIdJefe) inputIdJefe.value = "";
  };

  // Sincroniza los campos de jefatura según el grupo seleccionado
  const actualizarJefatura = () => {
    const grupoId = selGrupo.value;
    if (!grupoId) {
      limpiarJefatura();
      return;
    }

    // Busca el objeto completo del grupo para leer nameUser y encargadoId
    const grupo = grupos.find((g) => String(g.idGrupo) === String(grupoId));
    if (inputNombreJefe) {
      inputNombreJefe.value = grupo?.nameUser ?? "";
    }
    if (inputIdJefe) {
      inputIdJefe.value = grupo?.encargadoId ?? "";
    }
  };

  // Filtra y repuebla el <select> de grupos según la planta elegida
  const cargarGrupos = () => {
    const plantaId = selPlanta.value;
    selGrupo.innerHTML = '<option value="">Selecciona un grupo</option>';

    grupos
      .filter((g) => String(g.plantaId) === plantaId)
      .forEach((g) => {
        const option = new Option(g.nameGrupo, g.idGrupo);
        // Guardamos metadatos en data-* por si se necesitan en otras interacciones
        option.dataset.jefe = g.nameUser ?? "";
        option.dataset.idJefe = g.encargadoId ?? "";

        selGrupo.add(option);
      });

    // cargarGrupos();

    const grupoActual = selGrupo.dataset.actual;
    const existe = [...selGrupo.options].some((o) => o.value === grupoActual);

    if (existe) {
      selGrupo.value = grupoActual;
      actualizarJefatura();
    }
    // Habilita el select solo cuando hay una planta seleccionada y resetea jefatura
    selGrupo.disabled = plantaId === "";
    //limpiarJefatura();
  };

  // Escucha cambios en cascada: planta -> grupos -> jefatura
  selPlanta.addEventListener("change", cargarGrupos);
  selGrupo.addEventListener("change", actualizarJefatura);

  // Estado inicial al cargar la página
  cargarGrupos();
});

//valida contraseñas
document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("form");
  const password1 = document.getElementById("password1");
  const password2 = document.getElementById("password2");
  const contenedor = document.getElementById("contenedor");

  if (!password1 || !password2 || !contenedor) return;

  const validarContraseñas = () => {
    const pass1 = password1.value;
    const pass2 = password2.value;

    // Si ambos están vacíos, no molestes con error aún
    if (!pass1 && !pass2) {
      contenedor.innerHTML = "";
      password2.setCustomValidity("");
      return true;
    }

    if (pass1 !== pass2) {
      contenedor.innerHTML = `
        <div class="alert alert-danger py-2 small mb-2" role="alert">
          Las contraseñas no coinciden.
        </div>
      `;
      password2.setCustomValidity("Las contraseñas no coinciden.");
      return false;
    }

    contenedor.innerHTML = "";
    password2.setCustomValidity("");
    return true;
  };

  password1.addEventListener("input", validarContraseñas);
  password2.addEventListener("input", validarContraseñas);

  if (form) {
    form.addEventListener("submit", (e) => {
      if (!validarContraseñas()) {
        e.preventDefault();
        e.stopPropagation();
      }
    });
  }
});

/*
id=btnGuarzzdar
document.addEventListener("DOMContentLoaded", () => {
  const btn = document.querySelector("#btnGuarzzdar");
  if (!btn) return;

  const random = (number) => Math.floor(Math.random() * (number + 1));

  btn.addEventListener("click", () => {
    const rndCol = `rgb(${random(255)} ${random(255)} ${random(255)})`;
    document.body.style.backgroundColor = rndCol;
  });
});
*/