<?php

// Controlador da pagina "generica" da aplicação

namespace App\Controller\Pages;

use \App\Utils\View;

class Page{

    /**
     * Método responsavel por renderizar o topo da pagina
     * @return string
     */
    private static function getHeader(){
        return View::render('pages/header');
    }

    /**
     * Método responsavel por renderizar o rodapé da pagina
     * @return string
     */
    private static function getFooter(){
        return View::render('pages/footer');
    }

    /**
     * Método responsavel por renderizar o layout de paginação
     * @param Request $request
     * @param Pagination $objPagination
     * @return String
     */
    public static function getPagination($request, $objPagination){
        
        // Paginas
        $pages = $objPagination->getPages();

        // Verifica a quantidade de paginas

        // Se houver so uma pagina não tem paginação
        if(count($pages)<=1) 
            return '';

        // Links
        $links = '';

        // url atual sem GETS
        $url = $request->getRouter()->getCurrentUrl();

        // GET
        $queryParams = $request->getQueryParams();

        // Renderiza os links
        foreach($pages as $page){

            // Altera a pagina
            $queryParams['page'] = $page['page'];
            
            // link
            $link = $url.'?'.http_build_query($queryParams);

            // view
            $links .= View::render('pages/pagination/link', [
                'page' => $page['page'],
                'link' => $link,
                'active' => $page['current'] ? 'active' : ''
            ]);
        }

        // Renderiza box de paginação
        return View::render('pages/pagination/box', [
            'links' => $links
        ]);
    }

    /**
     * Método responsavel por retornar o conteudo (view) da pagina genérica
     * @param string $title -> Titulo da pagina para ser renderizada
     * @param string $content -> HTML da pagina para ser renderizada
     * @return string   
     */
    public static function getPage($title, $content){
        return View::render('pages/page', [
            'title' => $title,
            'header' => self::getHeader(),
            'content' => $content,
            'footer' => self::getFooter()
        ]);
    }

}