<?php

namespace App\controladores\personal;

use App\modelos\personal\usuarioModelo;

class usuarioControlador extends usuarioModelo
{
    public function listar_usuarios_controlador(): array
    {
        $TipoBusqueda = "";
        $iduser =  $_SESSION['iduser'];
        $nivel = $_SESSION['level'];
        if (($nivel == 0) || ($nivel == 1)) {
            $TipoBusqueda = "TodasLasPlantas";
        } else if ($nivel == 2) {
            $TipoBusqueda = "EncargadosGrupos";
        } else {
           exit;
        }
        
        return $this->listar_usuarios_modelo($TipoBusqueda, $iduser);
    }
}
