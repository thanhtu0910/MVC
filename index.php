<?php

require_once __DIR__.'/vendor/autoload.php';
use app\core\Application;

$app = new Application();

$router = new Router();
$router->get('/',function(){return 'HL';});

$router->get('/contact',function(){return 'CL';});


$app ->userRouter($router);

$app->run();
