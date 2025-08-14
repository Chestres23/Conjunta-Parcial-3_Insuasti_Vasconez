<?php
require __DIR__ . '/../../vendor/autoload.php';

use EduHack\controllers\EquipoController;

header('Content-Type: application/json');

$controller = new EquipoController();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    echo json_encode($controller->crear($data));
} elseif ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (isset($data['equipoId'], $data['retoId'])) {
        echo json_encode($controller->asignarReto($data['equipoId'], $data['retoId']));
    } else {
        echo json_encode(['error' => 'Datos incompletos']);
    }
} elseif ($method === 'GET') {
    // /equipos -> lista
    if (!isset($_GET['equipoId']) && !isset($_GET['retoId'])) {
        echo json_encode($controller->listar());
        exit;
    }

    // /equipos?equipoId=ID -> retos del equipo (formato consigna)
    if (isset($_GET['equipoId'])) {
        echo json_encode($controller->listarRetos($_GET['equipoId']));
        exit;
    }

    // /equipos?retoId=ID -> equipos por reto (resumen consigna)
    if (isset($_GET['retoId'])) {
        echo json_encode($controller->equiposPorReto($_GET['retoId']));
        exit;
    } elseif ($method === 'GET') {
        // Lista todos
        if (!isset($_GET['equipoId']) && !isset($_GET['retoId'])) {
            echo json_encode($controller->listar());
            exit;
        }

        // Retos de un equipo
        if (isset($_GET['equipoId'])) {
            echo json_encode($controller->listarRetos($_GET['equipoId']));
            exit;
        }

        // Equipos de un reto
        if (isset($_GET['retoId'])) {
            echo json_encode($controller->equiposPorReto($_GET['retoId']));
            exit;
        }
    }

}
