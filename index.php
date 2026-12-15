<?php
require __DIR__.'/vendor/autoload.php';
use App\controladores\vistasControlador;

//lee el env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$plantilla = new vistasControlador();
$plantilla->obtener_plantilla_controlador();