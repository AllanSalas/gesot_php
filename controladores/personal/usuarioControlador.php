<?php

namespace App\controladores\personal;

use App\modelos\personal\usuarioModelo;
use App\modelos\mainModelo;

class usuarioControlador extends usuarioModelo
{
    public function puede_ver_personal(): bool
    {
        $nivel = $_SESSION['level'] ?? null;
        return is_numeric($nivel) && in_array((int) $nivel, [0, 1, 2], true);
    }

    public function puede_usar_acciones(): bool
    {
        $nivel = $_SESSION['level'] ?? null;
        return is_numeric($nivel) && (int) $nivel === 0;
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

    public function guardar_usuario_controlador(): array
    {
        // 1. Permiso y token
        if (
            !$this->puede_usar_acciones()
            || !hash_equals($_SESSION['token_gesot'], (string) ($_POST['token'] ?? ''))
        ) {
            return ['ok' => false, 'mensaje' => 'Solicitud no autorizada.'];
        }

        // 2. Leer datos
        $name     = trim($_POST['nombres'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $clave    = $_POST['password'] ?? '';
        $confirma = $_POST['password_confirm'] ?? '';
        $grupoId  = (int) ($_POST['grupoId'] ?? 0);
        $plantaId = (int) ($_POST['plantaId'] ?? 0);

        // 3. Validar
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'mensaje' => 'Revisa el nombre y el correo.'];
        }
        if (strlen($clave) < 8 || strlen($clave) > 72 || $clave !== $confirma) {
            return ['ok' => false, 'mensaje' => 'La clave debe tener entre 8 y 72 caracteres y coincidir.'];
        }

        $roles = ['administrador' => 1, 'jefe' => 2, 'supervisor' => 3, 'tecnico' => 4];
        $nivel = $roles[$_POST['tipo_cuenta'] ?? ''] ?? null;

        // Un jefe (2) solo crea niveles inferiores al suyo
        if ($nivel === null || ((int) $_SESSION['level'] === 2 && $nivel <= 2)) {
            return ['ok' => false, 'mensaje' => 'Tipo de cuenta no permitido.'];
        }

        // 4. El grupo debe ser uno permitido y de la planta elegida
        $grupo = null;
        foreach ($this->grupos_permitidos_controlador() as $g) {
            if ((int) $g['idGrupo'] === $grupoId && (int) $g['plantaId'] === $plantaId) {
                $grupo = $g;
                break;
            }
        }
        if ($grupo === null) {
            return ['ok' => false, 'mensaje' => 'Grupo no válido.'];
        }

        if ($this->existe_email_modelo($email)) {
            return ['ok' => false, 'mensaje' => 'Ese correo ya está registrado.'];
        }

        // 5. Guardar
        $ok = $this->guardar_usuario_modelo([
            'name'        => $name,
            'email'       => $email,
            'password'    => password_hash($clave, PASSWORD_DEFAULT),
            'nivel'       => $nivel,
            'plantaId'    => $plantaId,
            'grupoId'     => $grupoId,
            'encargadoId' => $grupo['encargadoId'],
        ]);

        return ['ok' => $ok, 'mensaje' => $ok ? 'Usuario creado.' : 'No se pudo guardar.'];
    }

    public function resumen_personal_controlador()
    {
        $totalUsuarios = $this->CountUsersModelo();
        $total_plantas = $this->CountPlantasModelo();
        $total_grupos = $this->CountGruposModelo();
        $PlantasActivas = $this->PlantasActivas();
        $GruposActivas = $this->GruposActivas();


        $AllInfo = [
            'total_usuarios' => $totalUsuarios,
            'total_plantas'  => $total_plantas,
            'total_grupos'   => $total_grupos,
            'por_planta'     => $PlantasActivas,
            'por_grupo'      => $GruposActivas,
        ];

        return $AllInfo;
    }

    public function datos_usuario_controlador($tipo, $id)
    {
        return usuarioModelo::datos_usuario_modelo($tipo, $id);
    }

    public function usuario_editable_controlador(int $id): ?array
    {
        if (!$this->puede_usar_acciones()) {
            return null;
        }

        $usuario = $this->datos_usuario_modelo('Unico', $id)[0] ?? null;

        if ($usuario === null || (int) $usuario['nivel'] === 0) {
            return null;
        }

        return $usuario;
    }


    public function actualizar_usuario_controlador(int $id): array
    {
        // 1. Token y permiso sobre ESTE usuario
        if (
            !hash_equals($_SESSION['token_gesot'], (string) ($_POST['token'] ?? ''))
            || $this->usuario_editable_controlador($id) === null
        ) {
            return ['ok' => false, 'mensaje' => 'Solicitud no autorizada.'];
        }

        // 2. Leer datos
        $name     = trim($_POST['nombres'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $clave    = $_POST['password'] ?? '';
        $confirma = $_POST['password_confirm'] ?? '';
        $grupoId  = (int) ($_POST['grupoId'] ?? 0);
        $plantaId = (int) ($_POST['plantaId'] ?? 0);

        // 3. Validar
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'mensaje' => 'Revisa el nombre y el correo.'];
        }

        // La clave es opcional: solo se revisa si escribieron algo
        $cambiaClave = $clave !== '' || $confirma !== '';
        if ($cambiaClave && (strlen($clave) < 8 || strlen($clave) > 72 || $clave !== $confirma)) {
            return ['ok' => false, 'mensaje' => 'La clave debe tener entre 8 y 72 caracteres y coincidir.'];
        }

        $roles = ['administrador' => 1, 'jefe' => 2, 'supervisor' => 3, 'tecnico' => 4];
        $nivel = $roles[$_POST['tipo_cuenta'] ?? ''] ?? null;

        if ($nivel === null || ((int) $_SESSION['level'] === 2 && $nivel <= 2)) {
            return ['ok' => false, 'mensaje' => 'Tipo de cuenta no permitido.'];
        }

        $grupo = null;
        foreach ($this->grupos_permitidos_controlador() as $g) {
            if ((int) $g['idGrupo'] === $grupoId && (int) $g['plantaId'] === $plantaId) {
                $grupo = $g;
                break;
            }
        }
        if ($grupo === null) {
            return ['ok' => false, 'mensaje' => 'Grupo no válido.'];
        }

        if ($this->existe_email_modelo($email, $id)) {
            return ['ok' => false, 'mensaje' => 'Ese correo ya está registrado.'];
        }

        // 4. Actualizar
        $ok = $this->actualizar_usuario_modelo($id, [
            'name'        => $name,
            'email'       => $email,
            'password'    => $cambiaClave ? password_hash($clave, PASSWORD_DEFAULT) : null,
            'nivel'       => $nivel,
            'plantaId'    => $plantaId,
            'grupoId'     => $grupoId,
            'encargadoId' => $grupo['encargadoId'],
        ]);

        return ['ok' => $ok, 'mensaje' => $ok ? 'Usuario actualizado.' : 'No se pudo actualizar.'];
    }

    public function bloquear_usuario_controlador(string $id): array
    {
        // 1. Token y rol (el administrador solo visualiza)
        if (
            !$this->puede_usar_acciones()
            || !hash_equals($_SESSION['token_gesot'], (string) ($_POST['token'] ?? ''))
        ) {
            return ['ok' => false, 'mensaje' => 'Solicitud no autorizada.'];
        }
        $controlador = new usuarioControlador();
        $nuevoId = $controlador->decryption((string) $id);

        // 2. Bloquear
        $ok = $this->bloquear_usuario_modelo($nuevoId);

        return ['ok' => $ok, 'mensaje' => $ok ? 'Usuario bloqueado.' : 'No se pudo bloquear.'];
    }


    public function desbloquear_usuario_controlador(string $id): array
    {
        // 1. Token y rol (el administrador solo visualiza)
        if (
            !$this->puede_usar_acciones()
            || !hash_equals($_SESSION['token_gesot'], (string) ($_POST['token'] ?? ''))
        ) {
            return ['ok' => false, 'mensaje' => 'Solicitud no autorizada.'];
        }

        $controlador = new usuarioControlador();
        $nuevoId = $controlador->decryption((string) $id);

        // 2. Bloquear
        $ok = $this->desbloquear_usuario_modelo($nuevoId);

        return ['ok' => $ok, 'mensaje' => $ok ? 'Usuario desbloqueado.' : 'No se pudo desbloquear.'];
    }

    public function eliminar_usuario_controlador(string $id): array
    {
        // 1. Token y rol (el administrador solo visualiza)
        if (
            !$this->puede_usar_acciones()
            || !hash_equals($_SESSION['token_gesot'], (string) ($_POST['token'] ?? ''))
        ) {
            return ['ok' => false, 'mensaje' => 'Solicitud no autorizada.'];
        }

        $controlador = new usuarioControlador();
        $nuevoId = $controlador->decryption((string) $id);

        // 2. Eliminar
        $ok = $this->eliminar_usuario_modelo($nuevoId);

        return ['ok' => $ok, 'mensaje' => $ok ? 'Usuario desbloqueado.' : 'No se pudo desbloquear.'];
    }
}
