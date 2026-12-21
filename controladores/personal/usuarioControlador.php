<?php

namespace App\controladores\personal;

use App\modelos\personal\usuarioModelo;

class usuarioControlador extends usuarioModelo
{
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

    public function plantas_permitidas_controlador(): array
    {
        if (!$this->puede_ver_personal()) {
            return [];
        }
        if ((int) $_SESSION['level'] === 2) {
            return $this->listar_plantas_modelo((int) $_SESSION['idPlanta']);
        }
        return $this->listar_plantas_modelo();
    }

    public function grupos_permitidos_controlador(): array
    {
        if (!$this->puede_ver_personal()) {
            return [];
        }
        if ((int) $_SESSION['level'] === 2) {
            return $this->listar_grupos_modelo((int) $_SESSION['iduser']);
        }
        return $this->listar_grupos_modelo();
    }
}
