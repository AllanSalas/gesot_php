<?php

use App\controladores\personal\usuarioControlador;

$controlador = new usuarioControlador();
if (!$controlador->puede_ver_personal()) {
    echo '<div class="alert alert-warning py-2 small m-3">No tienes permisos suficientes</div>';
    return;
}

// Ajusta estos métodos a los que tengas en tu controlador/modelo
$stats = method_exists($controlador, 'resumen_personal_controlador')
    ? $controlador->resumen_personal_controlador()
    : [
        'total_usuarios' => 0,
        'total_plantas'  => 0,
        'total_grupos'   => 0,
        'por_planta'     => [],
        'por_grupo'      => [],
    ];

$baseUrl = $_ENV['BASE_URL'];
?>

<div class="container-fluid py-3 px-3 px-lg-4">
    <!-- Encabezado y accesos directos -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
        <div>
            <h6 class="fw-semibold mb-0">Portal de Personal</h6>
            <small class="text-muted">Accesos rápidos y resumen general</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?php echo $baseUrl; ?>new_usuario/" class="btn btn-primary btn-sm">
                <i class="bi bi-people me-1"></i>Personal
            </a>
            <a href="<?php echo $baseUrl; ?>evaluaciones/" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-clipboard-check me-1"></i>Evaluaciones
            </a>
            <a href="<?php echo $baseUrl; ?>login/" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </a>
        </div>
    </div>

    <!-- KPIs compactos -->
    <div class="row g-2 mb-3">
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="small text-muted">Usuarios registrados</div>
                    <div class="fs-5 fw-semibold"><?php echo (int) $stats['total_usuarios']; ?></div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="small text-muted">Plantas registradas</div>
                    <div class="fs-5 fw-semibold"><?php echo (int) $stats['total_plantas']; ?></div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="small text-muted">Grupos activos</div>
                    <div class="fs-5 fw-semibold"><?php echo (int) $stats['total_grupos']; ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Desgloses por planta y por grupo -->
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-semibold mb-0 small">Usuarios y plantas registradas</h6>
                        <a href="<?php echo $baseUrl; ?>personal/" class="small text-decoration-none">Ver listado</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Planta</th>
                                    <th class="text-end">Usuarios</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($stats['por_planta'])): ?>
                                    <?php foreach ($stats['por_planta'] as $planta): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($planta['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="text-end fw-medium"><?php echo (int) $planta['total']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-3">Sin datos de plantas</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-semibold mb-0 small">Usuarios por grupo</h6>
                        <a href="<?php echo $baseUrl; ?>evaluaciones/" class="small text-decoration-none">Ir a evaluaciones</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Grupo</th>
                                    <th>Planta</th>
                                    <th class="text-end">Usuarios</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($stats['por_grupo'])): ?>
                                    <?php foreach ($stats['por_grupo'] as $grupo): ?>
                                        <tr>
                                            <td class="fw-medium"><?php echo htmlspecialchars($grupo['nameGrupo'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="text-muted"><?php echo htmlspecialchars($grupo['namePlanta'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="text-end fw-medium"><?php echo (int) $grupo['total']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">Sin datos de grupos</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>