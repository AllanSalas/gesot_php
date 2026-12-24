<?php

use App\controladores\personal\usuarioControlador;
use App\modelos\mainModelo;

$controlador = new usuarioControlador();
if (!$controlador->puede_ver_personal()) {
    echo '<div class="alert alert-warning m-4">No tienes permisos suficientes</div>';
    return;
}
$usuarios = $controlador->listar_usuarios_controlador();

?>
<div class="container py-4" style="max-width: 960px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Personal</h1>
        <a href="<?= $_ENV['BASE_URL'] ?>new_usuario/" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus"></i> Agregar usuario
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="tabla-datos table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Nivel</th>
                            <th>Planta</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u):
                            [$color, $rol] = match ((int) $u['nivel']) {
                                1 => ['danger', 'Administrador'],
                                2 => ['success', 'Jefe'],
                                3 => ['warning', 'Supervisor'],
                                default => ['primary', 'Técnico'],
                            };
                        ?>
                            <tr class="<?= (int) $u['estado'] === 1 ? '' : 'table-secondary' ?>">
                                <td class="fw-semibold"><?= htmlspecialchars($u['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="badge rounded-pill bg-<?= $color ?>-subtle text-<?= $color ?>-emphasis"><?= $rol ?></span>
                                </td>
                                <td><?= htmlspecialchars($u['planta_nombre'] ?? 'Sin planta', ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="<?= $_ENV['BASE_URL'] ?>edit_usuario/<?= $controlador->encryption((string) $u['id']) ?>/"
                                            class="btn btn-sm btn-outline-primary" title="Modificar"><i class="bi bi-pencil"></i></a>

                                        <?php if ((int) $u['estado'] === 1) {  ?>
                                            <form action="<?= $_ENV['BASE_URL'] ?>ajax/usuarioAjax.php" method="POST"
                                                class="FormularioAjax d-inline-block m-0" data-form="bloquear">
                                                <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_gesot'], ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="bloquear_user" value="<?= $controlador->encryption((string) $u['id']) ?>">
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-secondary btn-bloquear"
                                                    title="Bloquear">
                                                    <i class="bi bi-lock"></i>
                                                </button>
                                            </form>
                                        <?php } else { ?>
                                            <form action="<?= $_ENV['BASE_URL'] ?>ajax/usuarioAjax.php" method="POST"
                                                class="FormularioAjax d-inline-block m-0" data-form="desbloquear">
                                                <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_gesot'], ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="desbloquear_user" value="<?= $controlador->encryption((string) $u['id']) ?>">
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-secondary btn-bloquear"
                                                    title="Desbloquear">
                                                    <i class="bi bi-unlock"></i>
                                                </button>
                                            </form>
                                        <?php } ?>

                                        <form action="<?= $_ENV['BASE_URL'] ?>ajax/usuarioAjax.php" method="POST"
                                            class="FormularioAjax d-inline-block m-0" data-form="delete">
                                            <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_gesot'], ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="eliminar_user" value="<?= $controlador->encryption((string) $u['id']) ?>">
                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-secondary btn-bloquear"
                                                title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo $_ENV['BASE_URL']; ?>vistas/js/personal/usuario.js"></script>