<?php
use DI\Container;
use Slim\Factory\AppFactory;
use Slim\Views\PhpRenderer;
use Src\Controllers\HomeController;


require __DIR__ . '/vendor/autoload.php';

$container = new Container();
AppFactory::setContainer($container);
$app = AppFactory::create();

$container->set(PhpRenderer::class, function () {
    return new PhpRenderer(__DIR__ . '/template');
});



$app->get('/home', [HomeController::class, 'index']);
$app->get('/create/category', [HomeController::class, 'create']);
$app->post('/create/category', [HomeController::class, 'store']);
$app->get('/category/delete/{id}', [HomeController::class, 'delete']);

$app->get('/category/update/{id}', [HomeController::class, 'update']);

$app->get('/category/show', [HomeController::class, 'showCategory']);



ORM::configure('mysql:host=database;dbname=docker');
ORM::configure('username', 'root');
ORM::configure('password', 'tiger');
$app->run();