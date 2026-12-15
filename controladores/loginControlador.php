<?php

namespace App\controladores;

use App\modelos\loginModelo;
use App\modelos\mainModelo;

class loginControlador extends loginModelo
{
    public function iniciar_sesion_controlador()
    {
        $email = mainModelo::limpiar_cadena($_POST['usuario_mail']);
        $clave = mainModelo::limpiar_cadena($_POST['clave_log']);

        /*== Comprobar campos vacios ==*/
        if ($email == "" || $clave == "") {
            return "No has llenado todos los campos que son requeridos.";
        }

        /*== Verificar integridad de los datos ==*/
        if (mainModelo::verificar_datos("[a-zA-Z0-9$@.-]{1,35}", $email)) {
            return "El email del usuario no coincide con el formato solicitado";
        }

        if (mainModelo::verificar_datos("[a-zA-Z0-9$@.-]{1,100}", $clave)) {
            return "La clave de usuario no coincide con el formato solicitado";
        }

        $datos_login = [
            "Usuario" => $email
        ];

        $datos_cuenta = loginModelo::iniciar_sesion_modelo($datos_login);
        if ($datos_cuenta->rowCount() == 1) {
            $row = $datos_cuenta->fetch(\PDO::FETCH_ASSOC);
            if (password_verify($clave, $row['password'])) {
                //entro
                session_start(['name' => 'GESOT']);
                $_SESSION['iduser'] = $row['usuario_id'];
                $_SESSION['name'] = $row['usuario_nombre'];
                $_SESSION['level'] = $row['nivel'];
                $_SESSION['grupoId'] = $row['grupoId'];
                $_SESSION['idPlanta'] = $row['plantaId'];
                $_SESSION['namePlanta'] = $row['planta_nombre'];
                $_SESSION['token_gesot'] = md5(uniqid(mt_rand(), true));
                return header("Location: " . $_ENV['BASE_URL'] . "home/");
            } else {
                return "Contraseña Incorrecta";
            }
        } else {
            return "Email no registrado";
        }
    }/* fin del controlador */

    /* controlador forzar cierre de sesion */
    public function forzar_cierre_sesion_controlador()
    {
        session_unset();
        session_destroy();
        if (headers_sent()) {
            return "<script> windows.Location.href='" . $_ENV['BASE_URL'] . "login/';</script>";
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
