<?php

namespace App\modelos;

class vistasModelo
{
    protected static function obtener_vistas_modelo($vistas)
    {
        if ($vistas === "logout") {
            return "logout";
        }

        if ($vistas === "login" || $vistas === "index" || $vistas === "") {
            return "login";
        }

        // Mapa directo: 'nombre-ruta' => 'ruta/del/archivo-view.php'
        $rutas = [
            "home"     => "./vistas/contenidos/home-view.php",
            "usuario"  => "./vistas/contenidos/personal/usuario-view.php",
            "personal" => "./vistas/contenidos/personal/personal-view.php",
            "personalindex" => "./vistas/contenidos/personal/personal-inicio-view.php",
        ];

        if (isset($rutas[$vistas]) && is_file($rutas[$vistas])) {
            return $rutas[$vistas];
        }

        return "404";
    }
}