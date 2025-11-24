<?php

namespace App\Controller\Admin;

use \App\Utils\View;

class Testimony extends Page{

    /**
     * Método responsavel por renderizar a view de listagem de depoimentos
     * @param Request $request
     * @return string
     */
    public static function getTestimonies($request){

        // Conteudo da home
        $content = View::render('admin/modules/testimonies/index', [

        ]);

        // Retorna pagina completa
        return parent::getPanel('Depoimentos > WDEV', $content, 'testimonies');
    }

}