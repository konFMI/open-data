<?php

require_once __DIR__ . '/../app/controllers/UserController.php';
require_once __DIR__ . '/../core/Router.php';

$router = new Router();

$router->get('/register', [UserController::class, 'register']);
$router->post('/register', [UserController::class, 'register']);

$router->dispatch('/open_data/public');
