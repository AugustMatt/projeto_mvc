<?php

use \App\Http\Response;
use \App\Controller\Admin;

// Rota login
$objRouter->get('/admin/login',[
    'middlewares' => [
        'required-admin-logout'
    ],
    function($request){
        return new Response(200, Admin\Login::getLogin($request));
    }
]);

// Rota login post
$objRouter->post('/admin/login',[
    'middlewares' => [
        'required-admin-logout'
    ],
    function($request){
        return new Response(200, Admin\Login::setLogin($request));
    }
]);

// Rota logout
$objRouter->get('/admin/logout',[
    'middlewares' => [
        'required-admin-login'
    ],
    function($request){
        return new Response(200, Admin\Login::setLogout($request));
    }
]);