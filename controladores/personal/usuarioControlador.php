<?php

namespace App\controladores\personal;

use App\modelos\personal\usuarioModelo;

class usuarioControlador extends usuarioModelo
{
    public function listar_usuarios_controlador(
        int $pagina = 1,
        int $porPagina = 15,
        string $busqueda = '',
        ?int $plantaId = null
    ): array {
        $pagina = max(1, $pagina);
        $porPagina = max(1, min(100, $porPagina));

        $idActual = (int) ($_SESSION['id'] ?? $_SESSION['iduser'] ?? 0);
        $nivelActual = (int) ($_SESSION['nivel'] ?? 4);
        $grupoActual = isset($_SESSION['grupoId']) ? (int) $_SESSION['grupoId'] : null;

        $datosFiltro = [
            'id_actual'    => $idActual,
            'nivel_actual' => $nivelActual,
            'planta_id'    => $plantaId,
            'grupo_id'     => $grupoActual,
            'busqueda'     => $busqueda,
            'offset'       => 0,
            'limit'        => $porPagina,
        ];

        $total = $this->contar_usuarios_modelo($datosFiltro);
        $totalPaginas = max(1, (int) ceil($total / $porPagina));

        if ($pagina > $totalPaginas) {
            $pagina = $totalPaginas;
        }

        $datosFiltro['offset'] = ($pagina - 1) * $porPagina;

        $stmt = $this->listar_usuarios_modelo($datosFiltro);
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $desde = $total > 0 ? ($datosFiltro['offset'] + 1) : 0;
        $hasta = $total > 0 ? ($datosFiltro['offset'] + count($items)) : 0;

        return [
            'permitido'     => $nivelActual <= 2,
            'nivel_actual'  => $nivelActual,
            'items'         => $items,
            'total'         => $total,
            'pagina_actual' => $pagina,
            'por_pagina'    => $porPagina,
            'total_paginas' => $totalPaginas,
            'desde'         => $desde,
            'hasta'         => $hasta,
        ];
    }
}
