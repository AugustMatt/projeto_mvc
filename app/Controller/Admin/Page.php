<?php

namespace App\Controller\Admin;

use \App\Utils\View;

class Page{

    /**
     * Modulos disponiveis no painel
     * @var array
     */
    private static $modules = [
        'home' => [
            'label' => 'Home',
            'link' => URL.'/admin'
        ],
        'testimonies' => [
            'label' => 'Depoimentos',
            'link' => URL.'/admin/testimonies'
        ],
        'users' => [
            'label' => 'Usuarios',
            'link' => URL.'/admin/user'
        ]
    ];

    /**
     * Método responsavel por retornar o conteudo (View) da extrutura generica de paginas do painel
     * @param string $title
     * @param string $content
     * @return string
     */
    public static function getPage($title, $content){
        return View::render('admin/page', [
            'title' => $title,
            'content' => $content
        ]);
    }
    
    /**
     * Método responsavel por renderizar a view do menu do painel
     * @param string $currentModule
     * @return string
     */
    private static function getMenu($currentModule){

        // Links do menu
        $links = '';

        // Itera os modulos
        foreach(self::$modules as $hash=>$module){
            $links .= View::render('admin/menu/link', [
                'label' => $module['label'],
                'link' => $module['link'],
                'current' => $hash == $currentModule ? 'text-danger' : ''
            ]);
        }

        // Retorna a renderização do menu
        return View::render('admin/menu/box', [
            'links' => $links
        ]);
    }

    /**
     * Método responsavel por renderizar a view do painel com conteudos dinamicos
     * @param string $title
     * @param string $content
     * @param string $currentModule
     * @return string
     */
    public static function getPanel($title, $content, $currentModule){

        // Renderiza a view do painel
        $contentPanel = View::render('admin/panel', [
            'menu' => self::getMenu($currentModule),
            'content' => $content
        ]);

        // Retorna a pagina renderizada
        return self::getPage($title, $contentPanel);
    }
    
}