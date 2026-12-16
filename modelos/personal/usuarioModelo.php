<?php

namespace App\modelos\personal;

use App\modelos\mainModelo;
use PDO;

class usuarioModelo extends mainModelo
{
    protected function listar_usuarios_modelo(array $datos)
    {
        $sqlBase = $this->construir_consulta_usuarios($datos);

        $sql = "SELECT
                    u.id,
                    u.name,
                    u.email,
                    u.nivel,
                    u.estado,
                    u.grupoId,
                    u.plantaId,
                    u.createdAt,
                    u.updatedAt
                " . $sqlBase['sql'] . "
                ORDER BY u.id ASC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->conectar()->prepare($sql);

        foreach ($sqlBase['params'] as $param => [$valor, $tipo]) {
            $stmt->bindValue($param, $valor, $tipo);
        }

        $stmt->bindValue(':limit', (int) $datos['limit'], PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $datos['offset'], PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    protected function contar_usuarios_modelo(array $datos): int
    {
        $sqlBase = $this->construir_consulta_usuarios($datos);

        $sql = "SELECT COUNT(*) " . $sqlBase['sql'];
        $stmt = $this->conectar()->prepare($sql);

        foreach ($sqlBase['params'] as $param => [$valor, $tipo]) {
            $stmt->bindValue($param, $valor, $tipo);
        }

        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    private function construir_consulta_usuarios(array $datos): array
    {
        $where = ["u.id != :id_actual"];
        $params = [
            ':id_actual' => [(int) $datos['id_actual'], PDO::PARAM_INT],
        ];

        $nivelActual = (int) ($datos['nivel_actual'] ?? 4);

        if ($nivelActual <= 1) {
            if (!empty($datos['planta_id']) && (int) $datos['planta_id'] > 0) {
                $where[] = "u.plantaId = :planta_id";
                $params[':planta_id'] = [(int) $datos['planta_id'], PDO::PARAM_INT];
            }
        } elseif ($nivelActual === 2) {
            if (!empty($datos['grupo_id'])) {
                $where[] = "u.grupoId = :grupo_id";
                $params[':grupo_id'] = [(int) $datos['grupo_id'], PDO::PARAM_INT];
            } else {
                $where[] = "1 = 0";
            }
        } else {
            $where[] = "1 = 0";
        }

        $busqueda = trim((string) ($datos['busqueda'] ?? ''));
        if ($busqueda !== '') {
            $where[] = "(u.name LIKE :busqueda_nombre OR u.email LIKE :busqueda_email)";
            $like = '%' . $busqueda . '%';
            $params[':busqueda_nombre'] = [$like, PDO::PARAM_STR];
            $params[':busqueda_email'] = [$like, PDO::PARAM_STR];
        }

        return [
            'sql'    => " FROM users AS u WHERE " . implode(" AND ", $where),
            'params' => $params,
        ];
    }
}
