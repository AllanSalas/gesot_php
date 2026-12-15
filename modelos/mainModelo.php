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
