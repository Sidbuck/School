<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/controllers/Router.php';

$router = new Router();
$router->route();
