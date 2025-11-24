<?php

use \App\Http\Response;
use \App\Controller\Pages;

//Rota para acessar pagina home
$objRouter->get('/',[
    function(){
        return new Response(200, Pages\Home::getHome());
    }
]);

//Rota para acessar pagina de sobre
$objRouter->get('/sobre', [
    function(){
        return new Response(200, Pages\About::getAbout());
    }
]);

//Rota dinamica
// $objRouter->get('/pagina/{idPagina}/{acao}', [
//     function($idPagina, $acao){
//         return new Response(200, 'Pagina '.$idPagina.' - '.$acao);
//     }
// ]);

//Rota para acessar pagina de depoimentos
$objRouter->get('/depoimentos', [
    function($request){
        return new Response(200, Pages\Testimony::getTestimonies($request));
    }
]);

//Rota para enviar um depoimento
$objRouter->post('/depoimentos', [
    function($request){
        return new Response(200, Pages\Testimony::insertTestimony($request));
    }
]);