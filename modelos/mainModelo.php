<?php

namespace App\modelos;

class mainModelo
{
    /*------- Funcion para conectar a BD-------*/
    public function conectar()
    {
        try {
            $conexion = new \PDO('mysql:host=' . $_ENV['HOST'] . ';dbname=' . $_ENV['DB_NAME'] . ';charset=' . $_ENV['CHARSET'], $_ENV['DB_USER_NAME'], $_ENV['DB_USER_PASS']);
            $conexion->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            return $conexion;
        } catch (\Exception $e) {
            echo "Error al conectarse a BBDD";
        }
    }

    /*--------- Funcion verificar datos ---------*/
    protected static function
    verificar_datos($filtro, $cadena)
    {
        if (preg_match("/^" . $filtro . "$/", $cadena)) {
            return false;
        } else {
            return true;
        }
    }

    /*--------- Funcion verificar fechas ---------*/
    protected static function verificar_fechas($fecha)
    {
        $valores = explode('-', $fecha);
        if (count($valores) == 3 && checkdate((int)$valores[1], (int)$valores[2], (int)$valores[0])) {
            return
                false;
        } else {
            return true;
        }
    } /*--------- Funcion paginador de tablas ---------*/

    /*--------- Encriptar cadenas ---------*/
    public function encryption($string)
    {
        $output = FALSE;
        $key = hash('sha256', $_ENV['SECRET_KEY']);
        $iv = substr(hash('sha256', $_ENV['SECRET_KEY']), 0, 16);
        $output = openssl_encrypt($string, $_ENV['METHOD'], $key, 0, $iv);
        $output = base64_encode($output);
        return rtrim(strtr(base64_encode($output), '+/', '-_'), '=');
    }


    /*--------- Desencriptar cadenas ---------*/
    public static function decryption($string)
    {
        $key = hash('sha256', $_ENV['SECRET_KEY']);
        $iv = substr(hash('sha256', $_ENV['SECRET_KEY']), 0, 16);
        $output = openssl_decrypt(base64_decode(strtr($string, '-_', '+/')), $_ENV['METHOD'], $key, 0, $iv);
        return $output;
    }
}
