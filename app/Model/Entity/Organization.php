<?php

// Classe de exemplo para simular um model
// Valores simulando um retorno do banco de dados

namespace App\Model\Entity;

class Organization{


    /**
     * ID da organização
     * @var integer
     */
    public $id = 1;

    /** 
     * Nome da organização
     * @var string
     */
    public $name = '@matuzo';

    /**
     * Site da organização
     * @var string
     */
    public $site = 'youtube.com/@matuzo';

    /**
     * Descrição da organização
     * @var string
     */
    public $description = 'Lorem Impsum...';


}