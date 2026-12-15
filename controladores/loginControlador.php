<?php

namespace App\controladores;

use App\modelos\loginModelo;
use App\modelos\mainModelo;

class loginControlador extends loginModelo
{
    public function iniciar_sesion_controlador()
    {
        $email = trim($_POST['usuario_mail']);
        $clave = $_POST['clave_log'];

        /*== Comprobar campos vacios ==*/
        if ($email === "" || $clave === "") {
            return "No has llenado todos los campos que son requeridos.";
        }

        /*== Formato basico ==*/
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($clave) > 100) {
            return "Error al logearse";
        }

        $datos_cuenta = loginModelo::iniciar_sesion_modelo(["Usuario" => $email]);
        $row = $datos_cuenta->fetch(\PDO::FETCH_ASSOC);

        if ($row && password_verify($clave, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['iduser']     = $row['usuario_id'];
            $_SESSION['name']       = $row['usuario_nombre'];
            $_SESSION['level']      = $row['nivel'];
            $_SESSION['grupoId']    = $row['grupoId'];
            $_SESSION['idPlanta']   = $row['plantaId'];
            $_SESSION['namePlanta'] = $row['planta_nombre'];
            $_SESSION['token_gesot'] = bin2hex(random_bytes(32));
            return header("Location: " . $_ENV['BASE_URL'] . "home/");
        }

        return "Error al logearse";
    }

    /* controlador forzar cierre de sesion */
    public function forzar_cierre_sesion_controlador()
    {
        session_unset();
        session_destroy();
        if (headers_sent()) {
            return "<script> window.location.href='" . $_ENV['BASE_URL'] . "login/';</script>";
        } else {
            return header("Location: " . $_ENV['BASE_URL'] . "login/");
        }
    }

    /* controlador cierre de sesion */
    public function cerrar_sesion_controlador()
    {
        session_unset();
        session_destroy();
        return header("Location: " . $_ENV['BASE_URL'] . "login/");
    }
}
