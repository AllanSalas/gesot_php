<?php

namespace App\controladores\personal;

use App\modelos\personal\usuarioModelo;

class usuarioControlador extends usuarioModelo
{
    public function listar_usuarios_controlador2(): array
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

    public function puede_ver_personal(): bool
    {
        $nivel = $_SESSION['level'] ?? null;
        return is_numeric($nivel) && in_array((int) $nivel, [0, 1, 2], true);
    }

    public function listar_usuarios_controlador(): array
    {
        if (!$this->puede_ver_personal()) {
            return [];
        }

        $nivel = (int) $_SESSION['level'];
        if ($nivel === 2) {
            return $this->listar_usuarios_modelo((int) $_SESSION['iduser']);
        }
        return $this->listar_usuarios_modelo();
    }
}
