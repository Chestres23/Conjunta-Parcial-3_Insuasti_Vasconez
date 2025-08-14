<?php
require __DIR__ . '/../../vendor/autoload.php';

use EduHack\controllers\MatchController;

header('Content-Type: application/json');

$controller = new MatchController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    echo json_encode($controller->generarMatch($data));
}
