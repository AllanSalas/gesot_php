<?php

namespace App\modelos;

class vistasModelo
{
	/*------- Modelo para obtener vistas-------*/
	protected static function obtener_vistas_modelo($vistas)
	{
		$direccion = "";

		if ($vistas == "logout") {
			return "logout";
		}

		$listaBlanca = ["home", "usuario", "personal"];
		$listaBasica = ["home", "login", "logout", "404",];

		if ($vistas == "usuario" || $vistas == "personal") {
			$direccion = "personal";
		}

		if (in_array($vistas, $listaBasica)) {
			if ($vistas == "login" || $vistas == "index") {
				$contenido = "login";
			} elseif ($vistas == "home") {
				$contenido = "home";
			} elseif ($vistas == "logout") {
				$contenido = "logout";
			} else {
				$contenido = "404";
			}

			if (is_file("./vistas/contenidos/" . $vistas . "-view.php")) {
				$contenido =	"./vistas/contenidos/" . $vistas . "-view.php";
			} else {
				$contenido = "404";
			}
		} else {
			if (in_array($vistas, $listaBlanca)) {
				if (is_file("./vistas/contenidos/" . $direccion . "/" . $vistas . "-view.php")) {
					$contenido =	"./vistas/contenidos/" . $direccion . "/" . $vistas . "-view.php";
				} else {
					$contenido = "404";
				}
			} else {
				$contenido = "404";
			}
		}
		return $contenido;
	}
}
