<?php

namespace App\Controller\Pages;

use \App\Utils\View;
use \App\Model\Entity\Organization;

class About extends Page{

    /**
     * Método responsavel por retornar o conteudo (view) da pagina de sobre
     * @return string
     */
    public static function getAbout(){

        // Simulando uma consulta num banco de dados que retorna valores para serem usados na renderização da pagina
        $obOrganization = new Organization;

        // HTML da pagina home renderizado
        $content = View::render('pages/about', [
            'name' => $obOrganization->name,
            'description' => $obOrganization->description,
            'site' => $obOrganization->site
        ]);

        // Retorna view da pagina sobre
        return parent::getPage('SOBRE > WDEV', $content);
    }

}