<?php

require __DIR__.'/includes/app.php';

use \App\Http\Router;

// Inicia o router
$objRouter = new Router(URL);

// Inclui as rotas de paginas
include __DIR__.'/routes/pages.php';

// Inclui as rotas do painel
include __DIR__.'/routes/admin.php';

//Imprime o response da rota
$objRouter->run()->sendResponse();