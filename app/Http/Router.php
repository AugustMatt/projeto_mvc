<?php

namespace App\Http;
use \Closure;
use \Exception;
use \ReflectionFunction;
use \App\Http\Middleware\Queue as MiddlewareQueue;

class Router{

    /**
     * URL completa do projeto (raiz)
     * @var string
     */
    private $url = '';

    /**
     * Prefixo de todas as rotas
     * @var string
     */
    private $prefix = '';

    /**
     * Indice de rotas
     * @var array
     */
    private $routes = [];

    /**
     * Instancia de requisição
     * @var Request
     */
    private $request;

    /**
     * Metodo responsavel por iniciar a classe
     */
    public function __construct($url){
        $this->request = new Request($this);
        $this->url = $url;
        $this->setPrefix();
    }

    /**
     * Metodo responsavel por definir o prefixo das rotas
     */
    private function setPrefix(){
        
        //Informações da URL atual
        $parseUrl = parse_url($this->url);

        //Define o prefixo
        $this->prefix = $parseUrl['path'] ?? '';
    }

    /**
     * Método responsavel por adicionar uma rota na classe
     * @param string $method
     * @param string $route
     * @param array $params
     */
    private function addRoute($method, $route, $params = []){
        
        //Validação dos parametros
        //Troca indice numerico do array params para indice de string 'controller' no objeto tipo closure
        foreach($params as $key => $value){
            if($value instanceof Closure){
                $params['controller'] = $value;
                unset($params[$key]);
                continue;
            }
        }

        // Se a rota não tiver middlewares, instancia um array (fila) vazia
        $params['middlewares'] = $params['middlewares'] ?? [];

        //Variaveis de rota
        $params['variables'] = [];

        //Padrão de validação das variaveis das rotas

        //Expressão que vai pegar tudo que estiver entre chaves na rota
        $patternVariable = '/{(.*?)}/';

        if(preg_match_all($patternVariable, $route, $matches)){
            $route = preg_replace($patternVariable, '(.*?)', $route);
            $params['variables'] = $matches[1];
        }

        //Padrão de validação da URL
        //Cria um padrão para a rota com a seguinte logica:
        //Inicia sempre com '/^'
        //Substitui '/' por '\/' da string de rota original
        //Finaliza sempre com '$/'
        //O objetivo disso é conseguir mapear rotas com parametros diferentes. Ex: /produto/1 de /produto/2...
        $patternRoute = '/^'.str_replace('/', '\/', $route).'$/';

        //Adiciona rota dentro da classe
        $this->routes[$patternRoute][$method] = $params;

    }

    /**
     * Método responsavel por definir uma rota de GET
     * @param string $route
     * @param array $params
     */
    public function get($route, $params = []){
        return $this->addRoute('GET', $route, $params);
    }

    /**
     * Método responsavel por definir uma rota de POST
     * @param string $route
     * @param array $params
     */
    public function post($route, $params = []){
        return $this->addRoute('POST', $route, $params);
    }

    /**
     * Método responsavel por definir uma rota de PUT
     * @param string $route
     * @param array $params
     */
    public function put($route, $params = []){
        return $this->addRoute('PUT', $route, $params);
    }

    /**
     * Método responsavel por definir uma rota de DELETE
     * @param string $route
     * @param array $params
     */
    public function delete($route, $params = []){
        return $this->addRoute('DELETE', $route, $params);
    }

    /**
     * Método responsavel por retornar a URI do projeto sem o prefixo
     * @return string
     */
    private function getUri(){
        //URI da requisição
        $uri = $this->request->getUri();

        //Fatia a URI com o prefixo
        //Fica localizada na ultima posição do array resultante
        $xUri = strlen($this->prefix) ? explode($this->prefix, $uri) : [$uri];

        //Retorna a URI sem o prefixo
        return end($xUri);
    }

    /**
     * Metodo responsavel por retornar os dados da rota atual
     * @return array
     */
    private function getRoute(){

        //URI
        $uri = $this->getUri();

        //Metodo HTTP
        $httpMethod = $this->request->getHttpMethod();

        //Valida as rotas
        foreach($this->routes as $patternRoute => $methods){

            //Verifica se a URI bate com o padrão
            if(preg_match($patternRoute, $uri, $matches)){

                //Verifica o metodo
                if(isset($methods[$httpMethod])){

                    //Remove a primeira posição
                    unset($matches[0]);

                    //Variaveis processadas
                    $keys = $methods[$httpMethod]['variables'];
                    $methods[$httpMethod]['variables'] = array_combine($keys, $matches);
                    $methods[$httpMethod]['variables']['request'] = $this->request;

                    //Retorno dos parametros da rota
                    return $methods[$httpMethod];
                }

                //Método não permitido/definido
                throw new Exception("Método não permitido", 405);
            }
        }

        //URL não encontrada
        throw new Exception("URL não encontrada", 404);
    }

    /**
     * Método responsavel por executar a rota atual
     * @return Response
     */
    public function run(){
        try{

            //Obtem a rota atual
            $route = $this->getRoute();

            //Verifica o controlador
            if(!isset($route['controller'])){
                throw new Exception("URL não pode ser processada", 500);
            }

            //Argumentos da função
            $args = [];

            //Reflection
            $reflection = new ReflectionFunction($route['controller']);
            foreach($reflection->getParameters() as $parameter){
                $name = $parameter->getName();
                $args[$name] = $route['variables'][$name] ?? '';
            }

            // Retorna a execução da fila de middlewares
            return (new MiddlewareQueue($route['middlewares'], $route['controller'], $args))->next($this->request);

        } catch(Exception $e) {
            return new Response($e->getCode(), $e->getMessage());
        }
    }

    /**
     * Método responsavel por retornar a url atual
     * @return String
     */
    public function getCurrentUrl(){
        return $this->url.$this->getUri();
    }

    /**
     * Método responsavel por redirecionar a url
     * @param string $route
     */
    public function redirect($route){
        
        //url
        $url = $this->url.$route;

        // Executa o redirect
        header('location: '.$url);

        exit;
    }

}