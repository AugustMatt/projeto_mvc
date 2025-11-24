<?php

// Classe responsavel por gerenciar as requisições HTTP da aplicação

namespace App\Http;

class Request{

    /**
     * Instancia do router
     * @var Router
     */
    private $router;

    /**
     * Método HTTP da requisição
     * @var string
     */
    private $httpMethod;

    /**
     * URI da pagina
     * @var string
     */
    private $uri;

    /**
     * Parametros da URL ($_GET)
     * @var array
     */
    private $queryParams = [];

    /**
     * Variaveis recebidas no POST da pagina ($_POST)
     * @var array
     */
    private $postVars = [];

    /**
     * Cabeçalho da requisição
     * @var array
     */
    private $headers = [];

    /**
     * Construtor da classe
     */
    public function __construct($router){
        $this->router = $router;
        $this->queryParams = $_GET ?? [];
        $this->postVars = $_POST ?? [];
        $this->headers = getallheaders();
        $this->httpMethod = $_SERVER['REQUEST_METHOD'] ?? '';
        $this->setUri();
    }

    /**
     * Método responsavel por definir a URI
     */
    private function setUri(){

        // URI completa (com GETS)
        $this->uri = $_SERVER['REQUEST_URI'] ?? '';

        // Remove GETS da URI
        $xURI = explode('?', $this->uri);
        $this->uri = $xURI[0];
    }

    /**
     * Método responsavel por retornar a instancia de router
     * @return Router
     */
    public function getRouter(){
        return $this->router;
    }

    /**
     * Método responsavel por retornar o metodo HTTP da requisição
     * @return string
     */
    public function getHttpMethod(){
        return $this->httpMethod;
    }

    /**
     * Método responsavel por retornar o URI da requisição
     * @return string
     */
    public function getUri(){
        return $this->uri;
    }

    /**
     * Método responsavel por retornar os headers da requisição
     * @return array
     */
    public function getHeaders(){
        return $this->headers;
    }

    /**
     * Método responsavel por retornar os parametros da url da requisição
     * @return array
     */
    public function getQueryParams(){
        return $this->queryParams;
    }

    /**
     * Método responsavel por retornar as variaveis POST da requisição
     * @return array
     */
    public function getPostVars(){
        return $this->postVars;
    }
}