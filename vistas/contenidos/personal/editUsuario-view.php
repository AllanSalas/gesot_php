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


$datos_usuario = $controlador->datos_usuario_controlador("Unico", $pagina[1]);

if (is_array($datos_usuario) && count($datos_usuario) === 1) {
    $campos = $datos_usuario[0];
    $plantas = $controlador->plantas_permitidas_controlador();
    $grupos = $controlador->grupos_permitidos_controlador();
?>
    <div class="container py-4" style="max-width: 720px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0">Editar cuenta</h1>
            <a href="<?= $_ENV['BASE_URL'] ?>personal/" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver a personal2
            </a>
        </div>

        <?php if ($resultado !== null): ?>
            <div class="alert alert-<?= $resultado['ok'] ? 'success' : 'danger' ?> py-2">
                <?= htmlspecialchars($resultado['mensaje'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="card shadow-sm">
            <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_gesot'], ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" id="idJefe" name="idJefe">

            <div class="card-body p-4">
                <h2 class="h6 mb-3">Datos personales</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nameId" class="form-label">Nombres</label>
                        <input
                            type="text"
                            class="form-control"
                            id="nameId"
                            name="nombres"
                            placeholder="Nombre Apellido"
                            value="<?= htmlspecialchars($campos['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="correo@ejemplo.com"
                            value="<?= htmlspecialchars($campos['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required>
                    </div>
                </div>

                <hr class="my-4">
                <h2 class="h6 mb-3">Acceso</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="password1" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password1" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                        <div class="form-text">Mínimo 8 caracteres.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="password2" class="form-label">Confirmar contraseña</label>
                        <input type="password" class="form-control" id="password2" name="password_confirm" autocomplete="new-password" required>
                    </div>
                    <div id="contenedor" class="col-12"></div>
                    <div class="col-12">
                        <span class="form-label d-block">Tipo de cuenta</span>
                        <div class="btn-group w-100" role="group" aria-label="Tipo de cuenta">

                            <?php foreach (['administrador' => 'Admin', 'jefe' => 'Jefe', 'supervisor' => 'Supervisor', 'tecnico' => 'Técnico'] as $valor => $texto): ?>
                                <?php
                                $cargo = "";
                                if ($campos['nivel'] === 1) {
                                    $cargo = 'administrador';
                                } else if ($campos['nivel'] === 2) {
                                    $cargo = 'jefe';
                                } else if ($campos['nivel'] === 3) {
                                    $cargo = 'supervisor';
                                } else if ($campos['nivel'] === 4) {
                                    $cargo = 'tecnico';
                                }
                                ?>
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="tipo_cuenta"
                                    id="rol-<?= $valor ?>"
                                    value="<?= $valor ?>"
                                    <?= $valor === $cargo ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-primary" for="rol-<?= $valor ?>"><?= $texto ?></label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <h2 class="h6 mb-3">Asignación</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="plantaId" class="form-label">Planta</label>
                        <select class="form-select" id="plantaId" name="plantaId" required>
                            <option value="">Selecciona</option>
                            <?php foreach ($plantas as $p): ?>
                                <option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === (int) $campos['plantaId'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="grupoId" class="form-label">Grupo</label>
                        <select class="form-select" id="grupoId" name="grupoId" required disabled
                            <select class="form-select" id="grupoId" name="grupoId" required disabled
                            data-actual="<?= (int) $campos['grupoId'] ?>"
                            data-grupos="<?= htmlspecialchars(json_encode($grupos), ENT_QUOTES, 'UTF-8') ?>">
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="nameJefe" class="form-label">Jefatura</label>
                        <input type="text" class="form-control bg-body-secondary" id="nameJefe" placeholder="Se completa al elegir el grupo" readonly>
                    </div>
                </div>
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary px-4">Crear cuenta</button>
            </div>
        </form>
    </div>
    <script src="<?php echo $_ENV['BASE_URL']; ?>vistas/js/personal/usuario.js"></script>
<?php } ?>