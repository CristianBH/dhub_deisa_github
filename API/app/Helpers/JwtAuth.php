<?php
namespace App\Helpers;


use Firebase\JWT\JWT;
use Illuminate\Support\Facades\DB;
use App\Usuario;


class JwtAuth{

    protected $key;

    function __construct()
    {
        $this->key = 'BD1676EDC0BA7A899309F6B780149FFA8D1FD47D7008FE11CB05ACAC7CA6B089';
    }


    public function login($user,$pass){

        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        if(trim($user)==''){
            $error['user'] = 'Campo Requerido';
            $campos_requeridos = 1;
        }
        if(trim($pass)==''){
            $error['pass'] = 'Campo Requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos ==0 )
        {

        $filtros = array(
            array('usuario' , $user),
            //array('password' , $pass),
            array('estado',1),
            //array('id_tipo_usuario',1) //TIPO USUARIO ADM
        );

        $usuario = Usuario::with('tipo_usuario')->where($filtros)->first();


        if(is_object($usuario))
        {

            if(decrypt($usuario->password) == trim($pass))
            {

            $token = array(
                'id' => $usuario->id,
                'usuario' => $usuario->usuario,
                'iat' => time(),
                'exp' => time() + (7 * 24 * 60 * 60)
            );


            $jwtEncode = JWT::encode($token,$this->getKey(),'HS256');

            $datos['estado'] = 1;
            $datos['msg'] = 'Usuario Logeado';
            $datos['usuario'] = $usuario;
            $datos['_token'] = $jwtEncode;

            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Clave Incorrecta, Vuelva a intentarlo';
                $datos['request'] = array(
                    'user' => $user,
                    'pass' => $pass
                );
            }

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Problema al logear el usuario, vuelva a intentarlo';
            $datos['request'] = array(
                'user' => $user,
                'pass' => $pass
            );
        }

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = array(
                'user' => $user,
                'pass' => $pass
            );
        }

        return $datos;

    }
    public function loginAdmin($user){

        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        if(trim($user)==''){
            $error['user'] = 'Campo Requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos ==0 ){

            $filtros = array(
                array('usuario' , $user),
                //array('password' , $pass),
                array('estado',1),
                //array('id_tipo_usuario',1) //TIPO USUARIO ADM
            );

            $usuario = Usuario::with('tipo_usuario')->where($filtros)->first();


        if(is_object($usuario)){

            $token = array(
                'id' => $usuario->id,
                'usuario' => $usuario->usuario,
                'iat' => time(),
                'exp' => time() + (7 * 24 * 60 * 60)
            );

            $jwtEncode = JWT::encode($token,$this->getKey(),'HS256');

            $datos['estado'] = 1;
            $datos['msg'] = 'Usuario Logeado';
            $datos['usuario'] = $usuario;
            $datos['_token'] = $jwtEncode;

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Problema al logear el usuario, vuelva a intentarlo';
            $datos['request'] = array(
                'user' => $user
            );
        }

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = array(
                'user' => $user
            );
        }

        return $datos;

    }

    public function login_web($email,$pass){

        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        if(trim($email)==''){
            $error['email'] = 'Campo Requerido';
            $campos_requeridos = 1;
        }
        if(trim($pass)==''){
            $error['pass'] = 'Campo Requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos ==0 )
        {

            $filtros = array(
                array('email' , $email),
                //array('password' , $pass),
                array('estado',1),
                array('id_tipo_usuario',2) //TIPO USUARIO ADM
            );

            $usuario = Usuario::with('tipo_usuario')->where($filtros)->first();

            if(is_object($usuario))
            {

                if(decrypt($usuario->password) == trim($pass))
                {

                    $token = array(
                        'id' => $usuario->id,
                        'usuario' => $usuario->usuario,
                        'iat' => time(),
                        'exp' => time() + (7 * 24 * 60 * 60)
                    );


                    $jwtEncode = JWT::encode($token,$this->getKey(),'HS256');

                    $datos['estado'] = 1;
                    $datos['msg'] = 'Usuario Logeado';
                    $datos['usuario'] = $usuario;
                    $datos['_token'] = $jwtEncode;

                }else{
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Clave Incorrecta, Vuelva a intentarlo';
                    $datos['request'] = array(
                        'email' => $email,
                        'pass' => $pass
                    );
                }

            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Problema al logear el usuario, vuelva a intentarlo';
                $datos['request'] = array(
                    'email' => $email,
                    'pass' => $pass
                );
            }

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = array(
                'email' => $email,
                'pass' => $pass
            );
        }

        return $datos;

    }

    public function decodeToken($jwtEncode){

        $decode = false;

        try{
            $jwtDecode = JWT::decode($jwtEncode,$this->getKey(),array('HS256'));
        }catch(\UnexpectedValueException $e){
            $decode = false;
        }catch(\DomainException $e){
            $decode = false;
        }

        if(is_object($jwtDecode)&&isset($jwtDecode->id))
        {
            $decode = true;
        }else{
            $decode = false;
        }

        if($decode)
        {
            return false;
        }else{
            return $jwtDecode;
        }


    }


    public function checkToken($jwtEncode){

        $auth = false;

        try{
            $decode = JWT::decode($jwtEncode,$this->getKey(),array('HS256'));
        }catch(\UnexpectedValueException $e){
            $auth = false;
        }catch(\DomainException $e){
            $auth = false;
        }

        if(is_object($decode)&&isset($decode->id))
        {
            $auth = true;
        }else{
            $auth = false;
        }

        return $auth;
    }

    /**
     * @return string
     */
    protected function getKey()
    {
        return $this->key;
    }

    /**
     * @param string $key
     */
    protected function setKey($key)
    {
        $this->key = $key;
    }


}