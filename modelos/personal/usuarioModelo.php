<?php

namespace App\modelos\personal;

use App\modelos\mainModelo;

class usuarioModelo extends mainModelo
{
    protected function listar_usuarios_modelo(?int $encargadoId = null): array
    {
        $sql = "SELECT u.id, u.name AS usuario_nombre, u.nivel, p.name AS planta_nombre
            FROM users AS u
            LEFT JOIN plantas AS p ON u.plantaId = p.id
            WHERE u.nivel != 0";

        if ($encargadoId !== null) {
            $sql .= " AND u.encargadoId = :encargado";
        }
        $sql .= " ORDER BY u.name ASC";

        $stmt = $this->conectar()->prepare($sql);
        if ($encargadoId !== null) {
            $stmt->bindValue(':encargado', $encargadoId, \PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    protected function listar_plantas_modelo(?int $plantaId = null): array
    {
        $sql = "SELECT id, name FROM plantas";
        if ($plantaId !== null) {
            $sql .= " WHERE id = :planta";
        }
        $sql .= " ORDER BY name ASC";

        $stmt = $this->conectar()->prepare($sql);
        if ($plantaId !== null) {
            $stmt->bindValue(':planta', $plantaId, \PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    protected function listar_grupos_modelo(?int $encargadoId = null): array
    {
        $sql = "SELECT g.id as idGrupo, g.name AS nameGrupo, g.plantaId, g.encargadoId, u.name AS nameUser
        FROM grupos AS g 
        LEFT JOIN users AS u ON g.encargadoId = u.id
        WHERE g.estado = 1";
        if ($encargadoId !== null) {
            $sql .= " AND g.encargadoId = :encargado";
        }
        $sql .= " ORDER BY g.name ASC";

        $stmt = $this->conectar()->prepare($sql);
        if ($encargadoId !== null) {
            $stmt->bindValue(':encargado', $encargadoId, \PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
