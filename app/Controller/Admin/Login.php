<?php

namespace App\Controller\Admin;

use \App\Utils\View;
use \App\Model\Entity\User;
use \App\Session\Admin\Login as SessionAdminLogin;

class Login extends Page{

    /**
     * Método responsavel por retornar a renderização da pagina de login
     * @param Request $request
     * @param string $errorMessage
     * @return string
     */
    public static function getLogin($request, $errorMessage = null){

        // Status
        $status = !is_null($errorMessage) ? Alert::getError($errorMessage) : '';

        // Conteudo da pagina de login
        $content = View::render('admin/login', [
            'status' => $status
        ]);

        // Retorna a pagina completa
        return parent::getPage('Login > WDEV', $content);
    }

    /**
     * Método responsavel por definir o login do usuario
     * @param Request $request
     */
    public static function setLogin($request){

        // Dados do post
        $postVars = $request->getPostVars();

        // Validação de existencia (é possivel adicionar validações customizadas se necessario)
        $email = $postVars['email'] ?? '';
        $senha = $postVars['senha'] ?? '';

        // Busca usuario pelo email
        $objUser = User::getUserByEmail($email);

        // Verifica se existe usuario
        if(!$objUser instanceof User){
            return self::getLogin($request, 'E-mail ou senha inválidos');
        }

        // Verifica a senha do usuario
        if(!password_verify($senha, $objUser->senha)){
            return self::getLogin($request, 'E-mail ou senha inválidos');
        }

        // Cria sessão de login
        SessionAdminLogin::login($objUser);

        // Redireciona o usuario para a home do admin
        $request->getRouter()->redirect('/admin');

    }

    /**
     * Método responsavel por deslogar o usuario
     * @param Request request
     */
    public static function setLogout($request){

        // Destroi sessão de login
        SessionAdminLogin::logout();

        // Redireciona o usuario para a tela de login
        $request->getRouter()->redirect('/admin/login');
    }

}