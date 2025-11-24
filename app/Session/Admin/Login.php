<?php

// Gerencia sessões de usuario admin

namespace App\Session\Admin;

class Login{

    /**
     * Método responsavel por iniciar a sessão
     */
    private static function init(){

        // Verifica se a sessão não é esta ativa
        if(session_status() != PHP_SESSION_ACTIVE){
            session_start();
        }
    }

    /**
     * Método responsavel por criar o login do usuario
     * @param User $objUser
     * @return boolean
     */
    public static function login($objUser){

        // Inicia a sessão
        self::init();

        // Define a sessão do usuario
        $_SESSION['admin']['usuario'] = [
            'id' => $objUser->id,
            'nome' => $objUser->nome,
            'email' => $objUser->email
        ];

        // Sucesso
        return true;
    }

    /**
     * Método responsavel por verificar se o usuario esta logado
     * @return boolean
     */
    public static function isLogged(){

        // Inicia a sessão
        self::init();

        // Retorna a verificação
        return isset($_SESSION['admin']['usuario']['id']);

    }

    /**
     * Método responsavel por executar o logou do usuario
     * @return boolean
     */
    public static function logout(){

        // Inicia a sessão
        self::init();

        // Desloga usuario
        unset($_SESSION['admin']['usuario']);

        // Sucesso
        return true;
    }

}