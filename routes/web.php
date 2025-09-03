<?php

require_once __DIR__ . '/../app/controllers/UserController.php';
require_once __DIR__ . '/../core/Router.php';

$router = new Router();
$basePath = '/open_data/public';

$router->get('/register', function() use ($basePath) {
    (new UserController(null, $basePath))->register();
});
$router->post('/register', function() use ($basePath) {
    (new UserController(null, $basePath))->register();
});

$router->dispatch($basePath);
