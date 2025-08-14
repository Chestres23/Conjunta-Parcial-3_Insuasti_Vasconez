<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/../../vendor/autoload.php';

use EduHack\controllers\HackathonController;

header('Content-Type: application/json');

$controller = new HackathonController();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Retos populares
    if (isset($_GET['id']) && isset($_GET['populares'])) {
        echo json_encode($controller->retosPopulares($_GET['id']));
        exit;
    }

    echo json_encode($controller->listar());
}
