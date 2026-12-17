<?php

use App\controladores\personal\usuarioControlador; ?>
<div class="container-fluid px-4">
    <h3 class="mt-4">Personal</h3>
    <?php
    $controlador = new usuarioControlador();
    if (!$controlador->puede_ver_personal()) {
        echo '<div class="alert alert-warning m-4">No tienes permisos suficientes</div>';
        return;
    }
    $usuarios = $controlador->listar_usuarios_controlador();
    ?>
    <div class="card mb-4">
        <div class="container-fluid p-3 left-50">
           <a href="<?php echo $_ENV['BASE_URL']; ?>usuario/" class="btn btn-primary">Agregar</a>
        </div>

        <div class="card-body">
            <table class="tabla-datos table table-hover w-100">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Nivel</th>
                        <th>Planta</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u):
                        $nivelBucle = $u['nivel'];
                        $pill = match ((int) $u['nivel']) {
                            1 => '<span class="badge rounded-pill text-bg-danger">Administrador</span>',
                            2 => '<span class="badge rounded-pill text-bg-success">Jefe</span>',
                            3 => '<span class="badge rounded-pill text-bg-warning">Supervisor</span>',
                            default => '<span class="badge rounded-pill text-bg-primary">Técnico</span>',
                        };
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($u['usuario_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo $pill; ?></td>
                            <td><?php echo htmlspecialchars($u['planta_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <a href="<?php echo $_ENV['BASE_URL']; ?>usuario/id=<?php echo (int) $u['id']; ?>/"
                                    class="btn btn-sm" title="Modificar"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="btn btn-sm btn-bloquear"
                                    data-id="<?php echo (int) $u['id']; ?>" title="Bloquear"><i class="bi bi-lock"></i></button>
                                <button type="button" class="btn btn-sm  btn-eliminar"
                                    data-id="<?php echo (int) $u['id']; ?>" title="Eliminar"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>