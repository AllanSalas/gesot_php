<?php

use App\controladores\personal\usuarioControlador;

if (isset($_POST['bloquear_user'])) {

    $ins_usuario = new usuarioControlador();

    /*--------- Bloquear un usuario desde tabla principal de Personal ---------*/
    if (isset($_POST['bloquear_user'])) {
        $id_user = $_POST['bloquear_user'];
        $ins_usuario->bloquear_usuario_controlador($id_user);
    }
} else {
    session_start(['name' => 'GESOT']);
    session_unset();
    session_destroy();
    header("Location: " . $_ENV['BASE_URL']  . "login/");
    exit();
}
