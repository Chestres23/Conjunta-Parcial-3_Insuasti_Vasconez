<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../../vendor/autoload.php';

use EduHack\controllers\ParticipanteController;

// Crear instancia
$controller = new ParticipanteController();

// Manejar método
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // ...
        break;
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $controller->crear($data);
        break;
    // etc.
}
