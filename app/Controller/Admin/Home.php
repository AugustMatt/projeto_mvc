<?php

namespace App\Controller\Admin;

use \App\Utils\View;

class Home extends Page{

    /**
     * Método responsavel por renderizar a view de home do painel
     * @param Request $request
     * @return string
     */
    public static function getHome($request){

        // Conteudo da home
        $content = View::render('admin/modules/home/index', [

        ]);

        // Retorna pagina completa
        return parent::getPanel('Home > WDEV', $content, 'home');
    }

}