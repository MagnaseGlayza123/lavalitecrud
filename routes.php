<?php
$router->get('/', function () {
    header('Location: ' . url('/index'));
    exit;
});

$router->get('/index', 'app/views/index.php');
$router->get('/index/create', 'app/views/create.php');
$router->post('/index/create', 'app/views/create.php');
$router->get('/index/update', 'app/views/update.php');
$router->post('/index/update', 'app/views/update.php');
$router->post('/index/Delete', 'app/views/Delete.php');