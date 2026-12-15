<?php

namespace App\controladores;

class sessionControlador
{
	public function verificarSession()
	{
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start([
				'name'            => 'GESOT',
				'cookie_httponly' => true,
				'cookie_samesite' => 'Lax',
				'cookie_secure'   => !empty($_SERVER['HTTPS']),
				'use_strict_mode' => true,
			]);
		}
		/*
cookie_httponly: JavaScript no puede leer la cookie, así que un XSS no se la lleva.
cookie_samesite => 'Lax': el navegador no envía la cookie en peticiones cruzadas desde otros sitios, lo que reduce el CSRF.
 Strict es más duro y a veces te saca la sesión al entrar desde un enlace externo.
cookie_secure: la cookie viaja solo por HTTPS. Con !empty($_SERVER['HTTPS']) queda activa en el hosting con HTTPS y no te rompe 
el local en http://.
use_strict_mode: PHP rechaza IDs de sesión que él no creó, lo que ayuda contra la fijación de sesión.
*/
	}
}
