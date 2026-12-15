<?php

namespace App\controladores;

class sessionControlador 
{
	public function verificarSession()
	{
		if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start(['name' => 'GESOT']);
	}
	}

}
