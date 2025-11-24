<?php

require_once __DIR__.'/vendor/autoload.php';
// use app\core\Router;
use app\core\Application;

$app = new Application();

// $router = new Router();
$app->router->get('/',function(){return 'HL';});

$app->router->get('/contact',function(){return 'CL';});


// $app ->userRouter($router);

$app->run();
