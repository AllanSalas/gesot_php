<?php

use App\controladores\personal\usuarioControlador;
use App\modelos\mainModelo;

$paginaActual = $pagina[1] ?? 1;
$busqueda = $_GET['q'] ?? '';
$idSesion = $_SESSION['iduser'] ?? $_SESSION['id_spm'] ?? 0;
$urlBase = $_ENV['BASE_URL'] . ($pagina[0] ?? 'personal') . '/';

$plantaRaw = $_GET['planta'] ?? '';
$plantaId = ($plantaRaw !== '' && ctype_digit((string) $plantaRaw)) ? (int) $plantaRaw : null;

$listado = $controlador->listar_usuarios_controlador(
    $paginaActual,
    15,
    $busqueda,
    $plantaId
);

$controlador = new usuarioControlador();
$listado = $controlador->listar_usuarios_controlador($paginaActual, 15, $idSesion, $busqueda);

$items = $listado['items'];
$total = $listado['total'];
$pag = $listado['pagina_actual'];
$totalPaginas = $listado['total_paginas'];
$desde = $listado['desde'];
$hasta = $listado['hasta'];
?>

<div class="container-fluid px-3 px-lg-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mt-4 mb-3 gap-2">
        <h1 class="h3 mb-0">Personal</h1>

        <!-- Buscador simple por GET -->
        <form method="GET" action="<?php echo htmlspecialchars($urlBase, ENT_QUOTES, 'UTF-8'); ?>" class="d-flex gap-2">
            <input type="text"
                   name="q"
                   class="form-control form-control-sm"
                   placeholder="Buscar por nombre, RUT, correo..."
                   value="<?php echo htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit" class="btn btn-primary btn-sm">Buscar</button>
            <?php if ($busqueda !== ''): ?>
                <a href="<?php echo htmlspecialchars($urlBase, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-outline-secondary btn-sm">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>#</th>
                            <th class="text-start">Nombre</th>
                            <th>Planta</th>
                            <th>Sección</th>
                            <th>Calificación</th>
                            <th>Privilegio</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($items) > 0): ?>
                            <?php foreach ($items as $index => $row): ?>
                                <?php
                                $numeroFila = $desde + $index;
                                $nombreCompleto = trim(($row['usuario_nombre'] ?? '') . ' ' . ($row['usuario_apellido'] ?? ''));
                                $idEncriptado = $row['usuario_id'];
                                ?>
                                <tr class="text-center">
                                    <td><?php echo $numeroFila; ?></td>
                                    <td class="text-start fw-medium">
                                        <?php echo htmlspecialchars($nombreCompleto, ENT_QUOTES, 'UTF-8'); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['planta_nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['seccion_nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <span class="me-1"><?php echo htmlspecialchars((string) ($row['usuario_calificacion'] ?? 0), ENT_QUOTES, 'UTF-8'); ?></span>
                                        <a href="<?php echo $_ENV['BASE_URL'] . 'user-situaciones/' . $idEncriptado . '/'; ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           title="Situaciones">
                                            <i class="bi bi-exclamation-triangle"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-dark">
                                            <?php echo htmlspecialchars($row['privilegio_texto'], ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-inline-flex gap-1">
                                            <a href="<?php echo $_ENV['BASE_URL'] . 'user-update/' . $idEncriptado . '/'; ?>"
                                               class="btn btn-sm btn-outline-success"
                                               title="Actualizar">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form class="FormularioAjax d-inline"
                                                  action="<?php echo $_ENV['BASE_URL']; ?>ajax/usuarioAjax.php"
                                                  method="POST"
                                                  data-form="delete">
                                                <input type="hidden" name="usuario_id_del" value="<?php echo $idEncriptado; ?>">
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-warning"
                                                        title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No se encontraron registros para mostrar.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($total > 0): ?>
            <div class="card-footer bg-white d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <div class="small text-muted">
                    Mostrando del <strong><?php echo $desde; ?></strong> al <strong><?php echo $hasta; ?></strong> de <strong><?php echo $total; ?></strong> registros
                </div>

                <?php if ($totalPaginas > 1): ?>
                    <?php
                    $queryString = $busqueda !== '' ? ('?q=' . urlencode($busqueda)) : '';
                    $rango = 2;
                    $inicioPag = max(1, $pag - $rango);
                    $finPag = min($totalPaginas, $pag + $rango);
                    ?>
                    <nav aria-label="Paginación de personal">
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item <?php echo $pag <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo htmlspecialchars($urlBase . ($pag - 1) . '/' . $queryString, ENT_QUOTES, 'UTF-8'); ?>">Anterior</a>
                            </li>

                            <?php for ($i = $inicioPag; $i <= $finPag; $i++): ?>
                                <li class="page-item <?php echo $i === $pag ? 'active' : ''; ?>">
                                    <a class="page-link" href="<?php echo htmlspecialchars($urlBase . $i . '/' . $queryString, ENT_QUOTES, 'UTF-8'); ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?php echo $pag >= $totalPaginas ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo htmlspecialchars($urlBase . ($pag + 1) . '/' . $queryString, ENT_QUOTES, 'UTF-8'); ?>">Siguiente</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
