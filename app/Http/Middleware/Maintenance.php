<?php

namespace App\Http\Middleware;

class Maintenance{

    /**
     * Método responsavel por executar o middleware
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle($request, $next){

        // Verifica o estado de manutenção da pagina
        if(getenv('MAINTENANCE') == 'true'){
            throw new \Exception("Página em manutenção. Tente novamente mais tarde.", 200);
        }

        // Executa o proximo nivel do middleware
        return $next($request);
    }

}