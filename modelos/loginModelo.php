<?php

namespace App\modelos;

use App\modelos\mainModelo;

class loginModelo extends mainModelo
{
	/*------- Modelo para iniciar sesion -------*/
	protected function iniciar_sesion_modelo($datos)
	{
		$sql = $this->conectar()->prepare("
		SELECT
    u.id AS usuario_id,
    u.name AS usuario_nombre,
    u.password,
    u.email,
    u.nivel,
    u.estado,
    u.grupoId,
    u.plantaId,
    p.id AS planta_id,
    p.name AS planta_nombre
FROM users AS u
INNER JOIN plantas AS p ON u.plantaId = p.id
WHERE u.email = :Usuario AND u.estado = 1");
		$sql->bindParam(":Usuario", $datos['Usuario']);
		$sql->execute();
		return $sql;
	}
}
