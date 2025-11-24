<?php

namespace App\Controller\Pages;

use \App\Utils\View;
use \App\Model\Entity\Organization;

class Home extends Page{

    /**
     * Método responsavel por retornar o conteudo (view) da home
     * @return string
     */
    public static function getHome(){

        // Simulando uma consulta num banco de dados que retorna valores para serem usados na renderização da pagina
        $obOrganization = new Organization;

        // HTML da pagina home renderizado
        $content = View::render('pages/home', [
            'name' => $obOrganization->name
        ]);

        // Retorna view da pagina home (insere o html de home.html em page.html)
        return parent::getPage('HOME > WDEV', $content);
    }

}