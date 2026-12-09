<?php
// Punt d'entrada: carrega classes, crea els objectes i registra les rutes.
session_start();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Tasca.php';
require_once __DIR__ . '/helpers/FlashMessages.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/TaskController.php';
require_once __DIR__ . '/Router.php';

try {
    $pdo = Database::getInstance()->getConnection();
    $tascaModel = new Tasca($pdo);
    $homeController = new HomeController();
    $taskController = new TaskController($tascaModel);

    $router = new Router();
    $router->get('/', [$homeController, 'index']);
    $router->get('/tasques', [$taskController, 'index']);
    $router->get('/tasques/create', [$taskController, 'create']);
    $router->post('/tasques', [$taskController, 'store']);
    $router->get('/tasques/{id}/edit', [$taskController, 'edit']);
    $router->post('/tasques/{id}', [$taskController, 'update']);
    $router->post('/tasques/{id}/delete', [$taskController, 'delete']);
    $router->dispatch();
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo '<h1>Error de connexió amb la base de dades</h1><p>Comprova la configuració de config/Database.php i que MySQL estigui en marxa.</p>';
}
