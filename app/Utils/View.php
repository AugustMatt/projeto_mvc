<?php

namespace App\Utils;

class View{

    /**
     * Variaveis padrões da view
     */
    private static $vars = [];

    /**
     * Método responsavel por definir os dados iniciais da classe
     * @param array $vars
     */
    public static function init($vars = []){
        self::$vars = $vars;
    }

    /**
     * Método responsavel por retornar o conteudo "literal" de um view
     * @param string $view -> sub-caminho dentro do diretorio "resources/view" que aponta para uma view
     * @return string
     */
    private static function getContentView($view){

        // Caminho do arquivo da view
        $file = __DIR__.'/../../resources/view/'.$view.'.html';

        // Verifica se o arquivo da view existe e retorna seu conteudo
        return file_exists($file) ? file_get_contents($file) : '';
    }

    /**
     * Método responsavel por retornar o conteudo renderizado (com variaveis dinamicas, etc) de uma view
     * @param string $view -> conteudo "literal" de uma view
     * @param array $vars -> variaveis dinamicas (strings/numericos)
     * @return string
     */
    public static function render($view, $vars = []){

        // Conteudo da view
        $contentView = self::getContentView($view);

        // Merge de variaveis padrões da view
        $vars = array_merge(self::$vars, $vars);

        // Chaves dos array de variaveis
        $keys = array_keys($vars);

        // Adiciona as chaves "{{ }}" as chaves do array
        $keys = array_map(function($item){
            return '{{'.$item.'}}';  
        }, $keys);

        // Retorna conteudo renderizado, substituindo as chaves pelos valores do array vars
        return str_replace($keys, array_values($vars), $contentView);

    }

}