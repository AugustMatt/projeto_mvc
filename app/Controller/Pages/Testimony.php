<?php

namespace App\Controller\Pages;

use \App\Utils\View;
use \App\Model\Entity\Testimony as EntityTestimony;
use \WilliamCosta\DatabaseManager\Pagination;

class Testimony extends Page{

    /**
     * Método responsavel por obter a renderização dos itens de depoimentos para a pagina
     * @param Request $request
     * @param Pagination $obPagination
     * @return string
     */
    private static function getTestimonyItems($request, &$objPagination){
        
        // Depoimentos
        $itens = '';

        // Paginação...

        // Quantidade total de registros
        $quantidadeTotal = EntityTestimony::getTestimonies(null, null, null, 'COUNT(*) as qtd')->fetchObject()->qtd;

        // Pagina atual
        $queryParams = $request->getQueryParams();
        $paginaAtual = $queryParams['page'] ?? 1;

        // Instancia de paginação
        $objPagination = new Pagination($quantidadeTotal, $paginaAtual, 2);

        // Resultados da pagina
        $results = EntityTestimony::getTestimonies(null, 'id DESC', $objPagination->getLimit());

        // Renderiza o item
        while($objTestimony = $results->fetchObject(EntityTestimony::class)){
    
            $itens .= View::render('pages/testimony/item', [
                'nome' => $objTestimony->nome,
                'mensagem' => $objTestimony->mensagem,
                'data' => date('d/m/Y H:i:s', strtotime($objTestimony->data))
            ]);
        
        }

        // Retorna os depoimentos
        return $itens;
    }

    /**
     * Método responsavel por retornar o conteudo (view) da pagina de depoimentos
     * @param Request $request
     * @return string
     */
    public static function getTestimonies($request){

        // HTML da pagina de depoimentos renderizado
        $content = View::render('pages/testimonies', [
            'itens' => self::getTestimonyItems($request, $objPagination),
            'pagination' => parent::getPagination($request, $objPagination)
        ]);

        // Retorna view da pagina de depoimentos
        return parent::getPage('DEPOIMENTOS > WDEV', $content);
    }

    /**
     * Metodo responsavel por cadastrar um depoimento
     * @param Request $request
     * @return string
     */
    public static function insertTestimony($request){

        // Dados do POST (formulario)
        $postVars = $request->getPostVars();

        // Nova instancia de depoimento
        $objTestimony = new EntityTestimony;
        $objTestimony->nome = $postVars['nome'];
        $objTestimony->mensagem = $postVars['mensagem'];
        $objTestimony->cadastrar();

        // Retorna para pagina de depoimentos apos cadastro
        return self::getTestimonies($request);
    }

}