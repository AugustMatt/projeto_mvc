<?php

use \App\Http\Response;
use \App\Controller\Admin;

// Rota de listagem de depoimentos
$objRouter->get('/admin/testimonies',[
    'middlewares' => [
        'required-admin-login'
    ],
    function($request){
        return new Response(200, Admin\Testimony::getTestimonies($request));
    }
]);
