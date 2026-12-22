<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use App\controladores\sessionControlador;
use App\controladores\personal\usuarioControlador;

// Lo mismo que hace index.php: cargar .env y abrir la sesión
Dotenv\Dotenv::createImmutable(dirname(__DIR__))->load();
(new sessionControlador())->verificarSession();

// Si no es la petición esperada, fuera
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['bloquear_user'])) {
    header('Location: ' . $_ENV['BASE_URL'] . 'login/');
    exit();
}

$controlador = new usuarioControlador();
$resultado = $controlador->bloquear_usuario_controlador((int) $_POST['bloquear_user']);

// Traducir la respuesta al formato que entiende alertas.js
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'Alerta' => $resultado['ok'] ? 'recargar' : 'simple',
    'Titulo' => $resultado['ok'] ? 'Listo' : 'Atención',
    'Texto'  => $resultado['mensaje'],
    'Tipo'   => $resultado['ok'] ? 'success' : 'error',
]);