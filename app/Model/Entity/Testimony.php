<?php

namespace App\Model\Entity;

use \WilliamCosta\DatabaseManager\Database;

class Testimony{

    /**
     * Id do depoimento
     * @var integer
     */
    public $id;

    /**
     * Nome do usuario que fez o depoimentos
     * @var string
     */
    public $nome;

    /**
     * Mensagem do depoimento
     * @var string
     */
    public $mensagem;

    /**
     * Data de publicação do depoimento
     * @var string
     */
    public $data;

    /**
     * Metodo responsavel por cadastrar a instancia atual no banco de dados
     * @return boolean
     */
    public function cadastrar(){
        
        // Define a data atual
        $this->data = date('Y-m-d H:i:s');
        
        // Insere depoimento no banco de dados
        $this->id = (new Database('depoimentos'))->insert([
            'nome' => $this->nome,
            'mensagem' => $this->mensagem,
            'data' => $this->data
        ]);

        // Sucesso
        return true;
    }

    /**
     * Método responsavel por retornar depoimentos
     * @param string $where
     * @param string $order
     * @param string $limit
     * @param string $fields
     * @return PDOStatement
     */
    public static function getTestimonies($where = null, $order = null, $limit = null, $fields = '*'){
        return (new Database('depoimentos'))->select($where, $order, $limit, $fields);
    }

}