<?php

session_start();

require_once __DIR__
    . '/controllers/ReparationController.php';

require_once __DIR__
    . '/views/web/WebReparationView.php';

require_once __DIR__
    . '/routes/Router.php';

$controller = new ReparationController();

$view = new WebReparationView();

Router::render(
    'web',
    [
        'controller' => $controller,
        'view' => $view
    ]
);