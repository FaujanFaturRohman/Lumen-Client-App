<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->get('/orders/get-request-json', 'OrdersController@getRequestJson');
$router->get('/orders/post-request-json', 'OrdersController@postRequestJson');
$router->get('/orders/comment-form', 'OrdersController@commentForm');
$router->post('/orders/comment-form', 'OrdersController@commentSubmit');`