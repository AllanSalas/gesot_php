<?php

use App\controladores\personal\usuarioControlador;

$nivel = $_SESSION['level'] ?? null;
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Personal</h1>

    <?php if ($nivel == 3 || $nivel == 4): ?>
        <div class="alert alert-warning mt-3" role="alert">
            No tienes permisos suficientes para ver este módulo.
        </div>
    <?php else:
        $controlador = new usuarioControlador();
        $usuarios = $controlador->listar_usuarios_controlador();
    ?>
        <div class="card mb-4">
            <div class="card-body">
                <table class="tabla-datos table table-hover w-100">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Nivel</th>
                            <th>Planta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u):
                            $nivelBucle = $u['nivel'];
                            if ($nivelBucle == 1) {
                                $pill = '<span class="badge rounded-pill text-bg-danger">Administrador</span>';
                            } else if ($nivelBucle == 2) {
                                $pill = '<span class="badge rounded-pill text-bg-success">Jefe</span>';
                            } else if ($nivelBucle == 3) {
                                $pill = '<span class="badge rounded-pill text-bg-warning">Supervisor</span>';
                            } else {
                                $pill = '<span class="badge rounded-pill text-bg-primary">Tecnico</span>';
                            }
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($u['usuario_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo $pill; ?></td>
                                <td><?php echo htmlspecialchars($u['planta_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>