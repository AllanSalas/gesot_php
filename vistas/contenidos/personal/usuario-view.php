<?php

use App\controladores\personal\usuarioControlador;

$controlador = new usuarioControlador();
if (!$controlador->puede_ver_personal()) {
    echo '<div class="alert alert-warning py-2 small m-3">No tienes permisos suficientes</div>';
    return;
}

$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $controlador->guardar_usuario_controlador();
}


$plantas = $controlador->plantas_permitidas_controlador();
$grupos = $controlador->grupos_permitidos_controlador();
?>

<div class="container py-3" style="max-width: 440px;">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
            <h6 class="fw-semibold mb-3">Crear Cuenta</h6>
            <?php if ($resultado !== null): ?>
                <div class="alert alert-<?= $resultado['ok'] ? 'success' : 'danger' ?> py-2 small">
                    <?= htmlspecialchars($resultado['mensaje'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="" class="needs-validation small" novalidate>
                <div class="row g-2 mb-2">
                    <div class="col-sm-6">
                        <label for="nameId" class="form-label mb-1">Nombres</label>
                        <input type="text" class="form-control form-control-sm" id="nameId" name="nombres" placeholder="Nombre Apellido" required>
                        <div class="invalid-feedback">Ingresa el nombre.</div>
                    </div>
                    <div class="col-sm-6">
                        <label for="email" class="form-label mb-1">Email</label>
                        <input type="email" class="form-control form-control-sm" id="email" name="email" placeholder="correo@ejemplo.com" required>
                        <div class="invalid-feedback">Ingresa un correo válido.</div>
                    </div>
                </div>

                <div class="row g-2 mb-2">
                    <div id="contenedor" class="col-12"></div>
                    <div class="col-sm-6">
                        <label for="password1" class="form-label mb-1">Contraseña</label>
                        <input type="password" class="form-control form-control-sm" id="password1" name="password" required>
                        <div class="invalid-feedback">Ingresa la contraseña.</div>
                    </div>
                    <div class="col-sm-6">
                        <label for="password2" class="form-label mb-1">Confirmar</label>
                        <input type="password" class="form-control form-control-sm" id="password2" name="password_confirm" required>
                        <div class="invalid-feedback">Confirma la contraseña.</div>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label d-block mb-1">Tipo de Cuenta</label>
                    <div class="d-flex flex-wrap gap-2">
                        <div class="form-check form-check-inline m-0">
                            <input class="form-check-input" type="radio" name="tipo_cuenta" id="rolAdmin" value="administrador">
                            <label class="form-check-label" for="rolAdmin">Admin</label>
                        </div>
                        <div class="form-check form-check-inline m-0">
                            <input class="form-check-input" type="radio" name="tipo_cuenta" id="rolJefe" value="jefe">
                            <label class="form-check-label" for="rolJefe">Jefe</label>
                        </div>
                        <div class="form-check form-check-inline m-0">
                            <input class="form-check-input" type="radio" name="tipo_cuenta" id="rolSupervisor" value="supervisor">
                            <label class="form-check-label" for="rolSupervisor">Supervisor</label>
                        </div>
                        <div class="form-check form-check-inline m-0">
                            <input class="form-check-input" type="radio" name="tipo_cuenta" id="rolTecnico" value="tecnico" checked>
                            <label class="form-check-label" for="rolTecnico">Técnico</label>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION['token_gesot'], ENT_QUOTES, 'UTF-8'); ?>">

                <div class="row g-2 mb-2">
                    <div class="col-sm-6">
                        <label for="plantaId" class="form-label mb-1">Planta</label>
                        <select class="form-select form-select-sm" id="plantaId" name="plantaId" required
                            data-grupos="..."
                            data-cargar-jefe="true">
                            <option value="">Selecciona</option>
                            <?php foreach ($plantas as $p): ?>
                                <option value="<?php echo (int) $p['id']; ?>">
                                    <?php echo htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Selecciona la planta.</div>
                    </div>
                    <div class="col-sm-6">
                        <label for="grupoId" class="form-label mb-1">Grupo</label>
                        <select class="form-select form-select-sm" id="grupoId" name="grupoId" required disabled
                            data-grupos="<?php echo htmlspecialchars(json_encode($grupos), ENT_QUOTES, 'UTF-8'); ?>">
                            <option value="">Selecciona</option>
                        </select>
                        <div class="invalid-feedback">Selecciona el grupo.</div>
                    </div>
                </div>

                <div class="mb-3">
                    <input type="hidden" id="idJefe" name="idJefe">
                    <label for="nameJefe" class="form-label mb-1">Jefatura</label>
                    <input
                        type="text"
                        class="form-control form-control-sm"
                        id="nameJefe"
                        name="nombreJefe"
                        readonly>
                </div>

                <button type="submit" class="btn btn-primary btn-sm w-100">Guardar</button>
            </form>
        </div>
    </div>
</div>
<script src="<?php echo $_ENV['BASE_URL']; ?>vistas/js/personal/usuario.js"></script>