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

    protected function existe_email_modelo(string $email): bool
    {
        $stmt = $this->conectar()->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() !== false;
    }

    protected function guardar_usuario_modelo(array $datos): bool
    {
        $sql = "INSERT INTO users
                (name, email, password, nivel, estado, plantaId, grupoId, encargadoId, createdAt, updatedAt)
            VALUES
                (:name, :email, :password, :nivel, 1, :plantaId, :grupoId, :encargadoId, NOW(), NOW())";

        $stmt = $this->conectar()->prepare($sql);

        return $stmt->execute([
            ':name'        => $datos['name'],
            ':email'       => $datos['email'],
            ':password'    => $datos['password'],
            ':nivel'       => $datos['nivel'],
            ':plantaId'    => $datos['plantaId'],
            ':grupoId'     => $datos['grupoId'],
            ':encargadoId' => $datos['encargadoId'],
        ]);
    }
}
