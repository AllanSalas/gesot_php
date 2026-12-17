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

    protected function listar_usuarios_modelo2($TipoBusqueda, $iduser): array
    {
        $sqlDatos = "";
        if ($TipoBusqueda == "TodasLasPlantas") {
            $sqlDatos = "SELECT  
                    u.id AS usuario_id,
                        u.name AS usuario_nombre,
                        u.password,
                        u.email,
                        u.nivel,
                        u.estado,
                        u.encargadoId,
                        u.grupoId,
                        u.plantaId,
                        p.id AS planta_id,
                        p.name AS planta_nombre
                    FROM users AS u
                    INNER JOIN plantas AS p ON u.plantaId = p.id
                    WHERE u.nivel != 0
                    ORDER BY u.name ASC";
        } elseif ($TipoBusqueda == "EncargadosGrupos") {
            $sqlDatos = "SELECT  
                    u.id AS usuario_id,
                        u.name AS usuario_nombre,
                        u.password,
                        u.email,
                        u.nivel,
                        u.estado,
                        u.encargadoId,
                        u.grupoId,
                        u.plantaId,
                        p.id AS planta_id,
                        p.name AS planta_nombre
                    FROM users AS u
                    INNER JOIN plantas AS p ON u.plantaId = p.id
                    WHERE u.encargadoId = '$iduser'";
        }

        $sql = $this->conectar()->prepare($sqlDatos);
        $sql->execute();
        return $sql->fetchAll(\PDO::FETCH_ASSOC);
    }
}
