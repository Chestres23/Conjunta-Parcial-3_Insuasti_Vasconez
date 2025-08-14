<?php
require __DIR__ . '/../../vendor/autoload.php';

use EduHack\controllers\RetoController;
use EduHack\controllers\EquipoController;

header('Content-Type: application/json');

$retoController = new RetoController();
$equipoController = new EquipoController();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    echo json_encode($retoController->crear($data));
}
elseif ($method === 'GET') {
    // Detalle por ID
    if (isset($_GET['id'])) {
        echo json_encode($retoController->detalle($_GET['id']));
        exit;
    }

    // Equipos por reto
    if (isset($_GET['retoId'])) {
        echo json_encode($equipoController->equiposPorReto($_GET['retoId']));
        exit;
    }

    // Lista todos
    echo json_encode($retoController->listar());
}
