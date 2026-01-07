<?php

namespace App\Http\Middleware;

use Closure;
use App\Helpers\JwtAuth;

class CheckJwt
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $datos = array();

        if(!isset($request->_token))
        {
            $datos['estado'] = 0;
            $datos['msg'] = 'se requiere token';

            return response($datos)->header('Content-Type','application/json');
//            return response($datos);

        }else{

            $jwt = new JwtAuth();

            $estado_token = $jwt->checkToken($request->_token);

            if($estado_token==false)
            {
                $datos['estado'] = 0;
                $datos['msg'] = 'se requiere token valido';
                return response($datos)->header('Content-Type','application/json');
//                return response($datos);
            }
        }

        return $next($request);
    }
}
