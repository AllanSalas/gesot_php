<?php

namespace App\modelos\personal;

use App\modelos\mainModelo;

class usuarioModelo extends mainModelo
{
    protected function listar_usuarios_modelo(?int $encargadoId = null): array
    {
        $sql = "SELECT u.id, u.name AS usuario_nombre, u.nivel, u.estado, p.name AS planta_nombre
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

    protected function existe_email_modelo(string $email, int $excluirId = 0): bool
    {
        $stmt = $this->conectar()->prepare("SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1");
        $stmt->execute([':email' => $email, ':id' => $excluirId]);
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

    protected function CountUsersModelo()
    {
        $sql = "SELECT COUNT(id) as total_usuarios 
        FROM `users`
        WHERE estado=1";
        $stmt = $this->conectar()->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
        //return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    protected function CountPlantasModelo()
    {
        $sql = "SELECT COUNT(id) as total_plantas 
        FROM `plantas`
        WHERE estado=1";
        $stmt = $this->conectar()->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
        //return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    protected function CountGruposModelo()
    {
        $sql = "SELECT COUNT(id) as total_grupos
        FROM `grupos`
        WHERE estado=1";
        $stmt = $this->conectar()->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
        //return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    protected function PlantasActivas()
    {
        $sql = "SELECT
                p.id,
                p.name,
                COUNT(u.id) AS total
                FROM `plantas` AS p
                LEFT JOIN `users` AS u
                ON u.plantaId = p.id
                AND u.estado = 1
                GROUP BY p.id, p.name
                ORDER BY total DESC, p.name ASC";
        $stmt = $this->conectar()->prepare($sql);
        $stmt->execute();
        // return (int) $stmt->fetchColumn();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    protected function GruposActivas()
    {
        $sql = "SELECT
                g.id,
                g.name AS nameGrupo,
                p.name AS namePlanta,
                COUNT(u.id) AS total
            FROM `grupos` AS g
            LEFT JOIN `plantas` AS p
                ON g.plantaId = p.id
            LEFT JOIN `users` AS u
                ON u.grupoId = g.id
               AND u.estado = 1
            WHERE g.estado = 1
            GROUP BY g.id, g.name, p.name
            HAVING COUNT(u.id) > 0
            ORDER BY total DESC, g.name ASC";

        $stmt = $this->conectar()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    protected function datos_usuario_modelo(?string $tipo, ?int $id): array
    {
        if ($tipo === "Unico") {
            if ($id === null) {
                return [];
            }

            $sql = "SELECT name, email, nivel, estado, plantaId, grupoId FROM users WHERE id = :id";
            $stmt = $this->conectar()->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        if ($tipo === "Conteo") {
            $sql = "SELECT name, email, nivel, estado, plantaId, grupoId FROM users";
            $stmt = $this->conectar()->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        return [];
    }

    protected function actualizar_usuario_modelo(int $id, array $datos): bool
    {
        $sql = "UPDATE users SET name = :name, email = :email, nivel = :nivel,
            plantaId = :plantaId, grupoId = :grupoId, encargadoId = :encargadoId,
            updatedAt = NOW()";

        $params = [
            ':id'          => $id,
            ':name'        => $datos['name'],
            ':email'       => $datos['email'],
            ':nivel'       => $datos['nivel'],
            ':plantaId'    => $datos['plantaId'],
            ':grupoId'     => $datos['grupoId'],
            ':encargadoId' => $datos['encargadoId'],
        ];

        // La clave solo se cambia si viene una nueva
        if ($datos['password'] !== null) {
            $sql .= ", password = :password";
            $params[':password'] = $datos['password'];
        }

        $sql .= " WHERE id = :id AND nivel > 1";

        return $this->conectar()->prepare($sql)->execute($params);
    }

    // usuarioModelo.php
    protected function bloquear_usuario_modelo(string $id, int $estado = 0): bool
    {
        $sql = "UPDATE users SET estado = :estado, updatedAt = NOW()
            WHERE id = :id";
        $stmt = $this->conectar()->prepare($sql);
        $stmt->execute([
            ':estado' => $estado,
            ':id'     => $id,
        ]);

        return $stmt->rowCount() > 0;
    }

    protected function desbloquear_usuario_modelo(int $id, int $estado = 1): bool
    {
        $sql = "UPDATE users SET estado = :estado, updatedAt = NOW()
            WHERE id = :id";
        $stmt = $this->conectar()->prepare($sql);
        $stmt->execute([
            ':estado' => $estado,
            ':id'     => $id,
        ]);

        return $stmt->rowCount() > 0;
    }

    protected function eliminar_usuario_modelo(int $id): bool
    {
       $sql = "DELETE FROM users WHERE id = :id AND nivel != 0";
        $stmt = $this->conectar()->prepare($sql);
        $stmt->execute([
            ':id'     => $id,
        ]);

        return $stmt->rowCount() > 0;
    }
}
