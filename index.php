<?php
// index.php - Ponto de entrada e roteamento global

require_once 'config/database.php';

// Captura a ação da URL
$action = $_GET['action'] ?? 'index';

// Carregar controller
require_once 'controllers/HomeController.php';
$controller = new HomeController();

// Roteamento centralizado
switch ($action) {
    case 'create':
        $controller->create();
        break;

    case 'update':
        $controller->update();
        break;

    case 'delete':
        $controller->delete();
        break;

    case 'index':
    default:
        $controller->index();
        break;
}