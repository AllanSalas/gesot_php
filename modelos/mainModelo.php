<?php

namespace App\modelos;

class mainModelo
{
    private $host;
    private $db_user_name;
    private $db_user_pass;
    private $db_name;
    private $charset;

    public function __construct()
    {
        $this->host = $_ENV['HOST'];
        $this->db_user_name = $_ENV['DB_USER_NAME'];
        $this->db_user_pass = $_ENV['DB_USER_PASS'];
        $this->db_name = $_ENV['DB_NAME'];
        $this->charset = $_ENV['CHARSET'];
    }

    /*------- Funcion para conectar a BD-------*/

    public function conectar()
    {
        try {
            $conexion = new \PDO('mysql:host=' . $this->host . ';dbname=' . $this->db_name . ';charset=' . $this->charset, $this->db_user_name, $this->db_user_pass);
            $conexion->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            return $conexion;
        } catch (\Exception $e) {
            echo "Error al conectarse a BBDD";
        }
    }

    /*------- Funcion para ejecutar consultas simples -------*/
    protected static function ejecutar_consultas_simple($consulta)
    {
        $sql = self::conectar()->prepare($consulta);
        $sql->execute();
        return $sql;
    }

    /*--------- Encriptar cadenas ---------*/
    public function encryption($string)
    {
        $output = FALSE;
        $key = hash('sha256', $_ENV['SECRET_KEY']);
        $iv = substr(hash('sha256', $_ENV['SECRET_KEY']), 0, 16);
        $output = openssl_encrypt($string, $_ENV['METHOD'], $key, 0, $iv);
        $output = base64_encode($output);
        return $output;
    }


    /*--------- Desencriptar cadenas ---------*/
    protected static function decryption($string)
    {
        $key = hash('sha256', $_ENV['SECRET_KEY']);
        $iv = substr(hash('sha256', $_ENV['SECRET_KEY']), 0, 16);
        $output = openssl_decrypt(base64_decode($string), $_ENV['METHOD'], $key, 0, $iv);
        return $output;
    }

    /*--------- Funcion generar codigos aleatorios ---------*/
    protected static function generar_codigo_aleatorio($letra, $longitud, $numero)
    {
        for ($i = 1; $i <= $longitud; $i++) {
            $aleatorio = rand(0, 9);
            $letra .= $aleatorio;
        }
        return $letra . "-" . $numero;
    }


    /*--------- Funcion generar codigos aleatorios ---------*/
    protected static function limpiar_cadena($cadena)
    {
        $cadena = trim($cadena);
        $cadena = stripcslashes($cadena);
        $cadena = str_ireplace("<script>", "", $cadena);
        $cadena = str_ireplace("</script>", "", $cadena);
        $cadena = str_ireplace("<script src>", "", $cadena);
        $cadena = str_ireplace("<script type>", "", $cadena);
        $cadena = str_ireplace("SELECT * FROM", "", $cadena);
        $cadena = str_ireplace("DELETE FROM", "", $cadena);
        $cadena = str_ireplace("INSERT INTO", "", $cadena);
        $cadena = str_ireplace("DROP TABLE", "", $cadena);
        $cadena = str_ireplace("DROP DATABASE", "", $cadena);
        $cadena = str_ireplace("TRUNCATE TABLE", "", $cadena);
        $cadena = str_ireplace("SHOW TABLES", "", $cadena);
        $cadena = str_ireplace("SHOW DATABASES", "", $cadena);
        $cadena = str_ireplace("<?php", "", $cadena);
        $cadena = str_ireplace("?>", "", $cadena);
        $cadena = str_ireplace("--", "", $cadena);
        $cadena = str_ireplace(">", "", $cadena);
        $cadena = str_ireplace("<", "", $cadena);
        $cadena = str_ireplace("[", "", $cadena);
        $cadena = str_ireplace(
            "]",
            "",
            $cadena
        );
        $cadena = str_ireplace("^", "", $cadena);
        $cadena = str_ireplace("==", "", $cadena);
        $cadena = str_ireplace(" ;", "", $cadena);
        $cadena = str_ireplace("::", "", $cadena);
        $cadena = stripcslashes($cadena);
        $cadena = trim($cadena);
        return $cadena;
    } /*--------- Funcion verificar datos ---------*/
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
        if (count($valores) == 3 && checkdate($valores[1], $valores[2], $valores[0])) {
            return
                false;
        } else {
            return true;
        }
    } /*--------- Funcion paginador de tablas ---------*/
    protected static function
    paginador_tablas(
        $pagina,
        $Npaginas,
        $url,
        $botones
    ) {
        $tabla = '<nav aria-label="Page navigation example"><ul class="pagination justify-content-center">';
        if ($pagina == 1) {
            $tabla .= '<li class="page-item disabled"><a class="page-link"><i class="fa-solid fa-angles-left"></i></a></li>';
        } else {
            $tabla .= '<li class="page-item"><a class="page-link" href="' . $url . '1/"><i
        class="fa-solid fa-angles-left"></i></a></li>
    <li class="page-item"><a class="page-link" href="' . $url . ($pagina - 1) . '/">Anterior</a></li>';
        }

        $ci = 0;
        for ($i = $pagina; $i <= $Npaginas; $i++) {
            if ($ci >= $botones) {
                break;
            }

            if ($pagina == $i) {
                $tabla .= '<li class="page-item"><a class="page-link active" href="' . $url . $i . '/">' . $i . '</a></li>';
            } else {
                $tabla .= '<li class="page-item"><a class="page-link" href="' . $url . $i . '/">' . $i . '</a></li>';
            }
            $ci++;
        }


        if ($pagina == $Npaginas) {
            $tabla .= '<li class="page-item disabled"><a class="page-link"><i class="fa-solid fa-angles-right"></i></a></li>';
        } else {
            $tabla .= '
        <li class="page-item"><a class="page-link" href="' . $url . ($pagina + 1) . '/">Siguiente</a></li>
        <li class="page-item"><a class="page-link" href="' . $url . $Npaginas . '/"><i
                    class="fa-solid fa-angles-right"></i></a></li>';
        }


        $tabla .= '</ul>
        </nav>';
        return $tabla;
    }
}
