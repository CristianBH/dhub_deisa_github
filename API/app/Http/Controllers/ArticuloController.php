<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Routing\Controller;
use App\Articulo;

class ArticuloController extends Controller
{

    public function verRegistros(Request $request)
    {
        $datos = array();
        $cant_x_pagina = 10;
        $filtros = array();

        if (!empty($request->id))
            $filtros[] = array('id', $request->id);
        if (!empty($request->id_tipo_Articulo))
            $filtros[] = array('id_tipo_Articulo', $request->id_tipo_Articulo);
        if (!empty($request->nombre))
            $filtros[] = array('nombre', 'like', '%' . $request->nombre . '%');
        if (!empty($request->apellido_paterno))
            $filtros[] = array('apellido_paterno', 'like', '%' . $request->apellido_paterno . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');
        if (!empty($request->rut))
            $filtros[] = array('rut', 'like', '%' . $request->rut . '%');
        if (!empty($request->email))
            $filtros[] = array('email', 'like', '%' . $request->email . '%');
        if (!empty($request->direccion))
            $filtros[] = array('direccion', 'like', '%' . $request->direccion . '%');
        if (!empty($request->telefono))
            $filtros[] = array('telefono', 'like', '%' . $request->telefono . '%');
        if (!empty($request->fecha_nacimiento))
            $filtros[] = array('fecha_nacimiento', 'like', '%' . $request->fecha_nacimiento . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');

        if (!empty($request->Articulo))
            $filtros[] = array('Articulo', 'like', '%' . $request->Articulo . '%');
        if (!empty($request->token_reset))
            $filtros[] = array('token_reset', $request->token_reset);
        if (!empty($request->token))
            $filtros[] = array('token', $request->token);
        if (!empty($request->estado_reset))
            $filtros[] = array('estado_reset', $request->estado_reset);
        if (!empty($request->estado))
            $filtros[] = array('estado', $request->estado);


        /* CANTIDAD REGISTROS X PAG */

        if (!empty($request->cant_x_pagina) && (int)$request->cant_x_pagina > 0) {
            $cant_x_pagina = $request->cant_x_pagina;
        }
        /*
        $filtros = array(
            //array('nombre','bb'),
            //array('apellido','baeza')
        );
        */

        $cant_reg = Articulo::count();

        if ($cant_reg > 0) {
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            // Generamos la consulta
            //$datos['registros'] = $Articulos = Articulo::with('tipo_Articulo')->where($filtros)->paginate($cant_x_pagina);
            $datos['registros'] = $Articulos = Articulo::with('tipo_Articulo')->where($filtros)->get();


        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function verRegistro(Request $request)
    {

        $datos = array();
        $filtros = array();
        $error = array();
        $campos_requeridos = 0;


        /* VALIDACION CAMPOS */
        if (empty($request->id) || (int)$request->id == 0) {
            $error['id'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        /* CAMPOS FILTRO */
        if (!empty($request->id))
            $filtros[] = array('id', $request->id);
        if (!empty($request->id_tipo_Articulo))
            $filtros[] = array('id_tipo_Articulo', $request->id_tipo_Articulo);
        if (!empty($request->nombre))
            $filtros[] = array('nombre', 'like', '%' . $request->nombre . '%');
        if (!empty($request->apellido_paterno))
            $filtros[] = array('apellido_paterno', 'like', '%' . $request->apellido_paterno . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');
        if (!empty($request->rut))
            $filtros[] = array('rut', 'like', '%' . $request->rut . '%');
        if (!empty($request->email))
            $filtros[] = array('email', 'like', '%' . $request->email . '%');
        if (!empty($request->direccion))
            $filtros[] = array('direccion', 'like', '%' . $request->direccion . '%');
        if (!empty($request->telefono))
            $filtros[] = array('telefono', 'like', '%' . $request->telefono . '%');
        if (!empty($request->fecha_nacimiento))
            $filtros[] = array('fecha_nacimiento', 'like', '%' . $request->fecha_nacimiento . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');

        if (!empty($request->Articulo))
            $filtros[] = array('Articulo', 'like', '%' . $request->Articulo . '%');
        if (!empty($request->token_reset))
            $filtros[] = array('token_reset', $request->token_reset);
        if (!empty($request->token))
            $filtros[] = array('token', $request->token);
        if (!empty($request->estado_reset))
            $filtros[] = array('estado_reset', $request->estado_reset);
        if (!empty($request->estado))
            $filtros[] = array('estado', $request->estado);


        if ($campos_requeridos == 0) {

            $cant_reg = Articulo::count();

            if ($cant_reg > 0) {

                // Generamos la consulta
                //$registros = Articulo::with('tipo_Articulo')->with('persona')->where($filtros)->find($request->id);
                $registros = Articulo::with('tipo_Articulo')->where($filtros)->find($request->id);

                if ($registros->count()) {
                    $datos['estado'] = 1;
                    $datos['registros'] = $registros;
                    $datos['request'] = $request->all();

                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Registro no encontrado';
                    $datos['request'] = $request->all();
                }

            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Sin registros';
                $datos['request'] = $request->all();
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['request'] = $request->all();
            $datos['error'] = $error;
        }

        return response($datos)->header('Content-Type', 'application/json');

    }

    public function registrar(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        $Articulo = new Articulo();


        /* VALIDACION CAMPOS 
      

        if (empty($request->art_cat) || trim($request->art_cat) == '') {
            $error['art_cat'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->empresas_holding_grupos_inmob) || trim($request->empresas_holding_grupos_inmob) == '') {
            $error['empresas_holding_grupos_inmob'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        if (empty($request->estados_articulos) || trim($request->estados_articulos) == '') {
            $error['estados_articulos'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->numero_de_serie) || trim($request->numero_de_serie) == '') {
            $error['numero_de_serie'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->numero_de_lote) || trim($request->numero_de_lote) == '') {
            $error['numero_de_lote'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->moneda_precio_lista) || trim($request->moneda_precio_lista) == '') {
            $error['moneda_precio_lista'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->precio_lista_original) || trim($request->precio_lista_original) == '') {
            $error['precio_lista_original'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->precio_minimo_inmobiliaria) || trim($request->precio_minimo_inmobiliaria) == '') {
            $error['precio_minimo_inmobiliaria'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        if (empty($request->precio_lista) || trim($request->precio_lista) == '') {
            $error['precio_lista'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->precio_inmobiliaria) || trim($request->precio_inmobiliaria) == '') {
            $error['precio_inmobiliaria'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->descto_autorizado) || trim($request->descto_autorizado) == '') {
            $error['descto_autorizado'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->pctg_descto_autorizado) || trim($request->pctg_descto_autorizado) == '') {
            $error['pctg_descto_autorizado'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->precio_venta) || trim($request->precio_venta) == '') {
            $error['precio_venta'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->numero_de_lote_extendido) || trim($request->numero_de_lote_extendido) == '') {
            $error['numero_de_lote_extendido'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->modelo) || trim($request->modelo) == '') {
            $error['modelo'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->tipo) || trim($request->tipo) == '') {
            $error['tipo'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->sup_construida) || trim($request->sup_construida) == '') {
            $error['sup_construida'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->sup_terreno) || trim($request->sup_terreno) == '') {
            $error['sup_terreno'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->ubicacion) || trim($request->ubicacion) == '') {
            $error['ubicacion'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->manzana_o_lote) || trim($request->manzana_o_lote) == '') {
            $error['manzana_o_lote'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->piso) || trim($request->piso) == '') {
            $error['piso'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->cant_pisos) || trim($request->cant_pisos) == '') {
            $error['cant_pisos'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->cant_dormitorios) || trim($request->cant_dormitorios) == '') {
            $error['cant_dormitorios'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->cant_escritorios) || trim($request->cant_escritorios) == '') {
            $error['cant_escritorios'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->cant_banos) || trim($request->cant_banos) == '') {
            $error['cant_banos'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->orientacion) || trim($request->orientacion) == '') {
            $error['orientacion'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->linea) || trim($request->linea) == '') {
            $error['linea'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->sup_interior) || trim($request->sup_interior) == '') {
            $error['sup_interior'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->sup_terraza) || trim($request->sup_terraza) == '') {
            $error['sup_terraza'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->sup_terraza_azotea) || trim($request->sup_terraza_azotea) == '') {
            $error['sup_terraza_azotea'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->sup_jardin) || trim($request->sup_jardin) == '') {
            $error['sup_jardin'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->sup_util) || trim($request->sup_util) == '') {
            $error['sup_util'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->sup_servidumbre) || trim($request->sup_servidumbre) == '') {
            $error['sup_servidumbre'] = 'campo requerido';
            $campos_requeridos = 1;
        }
     
        if (empty($request->sup_zona_proteccion) || trim($request->sup_zona_proteccion) == '') {
            $error['sup_zona_proteccion'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->sup_loggia) || trim($request->sup_loggia) == '') {
            $error['sup_loggia'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->sup_total_sin_azotea_ni_jardin) || trim($request->sup_total_sin_azotea_ni_jardin) == '') {
            $error['sup_total_sin_azotea_ni_jardin'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->sup_total) || trim($request->sup_total) == '') {
            $error['sup_total'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->url_dibujo1) || trim($request->url_dibujo1) == '') {
            $error['url_dibujo1'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->url_dibujo2) || trim($request->url_dibujo2) == '') {
            $error['url_dibujo2'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->cliente) || trim($request->cliente) == '') {
            $error['cliente'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->vta_lin) || trim($request->vta_lin) == '') {
            $error['vta_lin'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->id_broker_bloq) || trim($request->id_broker_bloq) == '') {
            $error['id_broker_bloq'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->secundario_en_grupo) || trim($request->secundario_en_grupo) == '') {
            $error['secundario_en_grupo'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->secundario_en_uso_y_goce) || trim($request->secundario_en_uso_y_goce) == '') {
            $error['secundario_en_uso_y_goce'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->rol) || trim($request->rol) == '') {
            $error['rol'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->poligono) || trim($request->poligono) == '') {
            $error['poligono'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->extension_articulos_datos_adicionales) || trim($request->extension_articulos_datos_adicionales) == '') {
            $error['extension_articulos_datos_adicionales'] = 'campo requerido';
            $campos_requeridos = 1;
        }

      
        if (empty($request->estado)) {
            $error['estado'] = 'campo requerido';
            $campos_requeridos = 1;
        }  */


        /* FIN - VALIDACION CAMPOS */

        if ($campos_requeridos == 0) {


                $Articulo->art_cat = $request->art_cat;
                $Articulo->empresas_holding_grupos_inmob = $request->empresas_holding_grupos_inmob;
                $Articulo->estados_articulos = $request->estados_articulos;
                $Articulo->numero_de_serie = $request->numero_de_serie;
                $Articulo->numero_de_lote = $request->numero_de_lote;
                $Articulo->moneda_precio_lista = $request->moneda_precio_lista;
                $Articulo->precio_lista_original = $request->precio_lista_original;
                $Articulo->precio_minimo_inmobiliaria = $request->precio_minimo_inmobiliaria;
                $Articulo->precio_lista = $request->precio_lista;
                $Articulo->precio_inmobiliaria = $request->precio_inmobiliaria;

                $Articulo->descto_autorizado = $request->descto_autorizado;
                $Articulo->pctg_descto_autorizado = $request->pctg_descto_autorizado;
                $Articulo->precio_venta = $request->precio_venta;
                $Articulo->numero_de_lote_extendido = $request->numero_de_lote_extendido;
                $Articulo->modelo = $request->modelo;
                $Articulo->tipo = $request->tipo;
                $Articulo->sup_construida = $request->sup_construida;
                $Articulo->sup_terreno = $request->sup_terreno;
                $Articulo->ubicacion = $request->ubicacion;
                $Articulo->manzana_o_lote = $request->manzana_o_lote;

                $Articulo->piso = $request->piso;
                $Articulo->cant_pisos = $request->cant_pisos;
                $Articulo->cant_dormitorios = $request->cant_dormitorios;
                $Articulo->cant_escritorios = $request->cant_escritorios;
                $Articulo->cant_banos = $request->cant_banos;
                $Articulo->orientacion = $request->orientacion;
                $Articulo->linea = $request->linea;
                $Articulo->sup_interior = $request->sup_interior;
                $Articulo->sup_terraza = $request->sup_terraza;
                $Articulo->sup_terraza_azotea = $request->sup_terraza_azotea;

                $Articulo->sup_jardin = $request->sup_jardin;
                $Articulo->sup_util = $request->sup_util;
                $Articulo->sup_servidumbre = $request->sup_servidumbre;
                $Articulo->sup_zona_proteccion = $request->sup_zona_proteccion;
                $Articulo->sup_loggia = $request->sup_loggia;
                $Articulo->sup_total_sin_azotea_ni_jardin = $request->sup_total_sin_azotea_ni_jardin;
                $Articulo->sup_total = $request->sup_total;
                $Articulo->url_dibujo1 = $request->url_dibujo1;
                $Articulo->url_dibujo2 = $request->url_dibujo2;
                $Articulo->cliente = $request->cliente;

                $Articulo->vta_lin = $request->vta_lin;
                $Articulo->id_broker_bloq = $request->id_broker_bloq;
                $Articulo->secundario_en_grupo = $request->secundario_en_grupo;
                $Articulo->secundario_en_uso_y_goce = $request->secundario_en_uso_y_goce;
                $Articulo->rol = $request->rol;
                $Articulo->poligono = $request->poligono;
                $Articulo->extension_articulos_datos_adicionales = $request->extension_articulos_datos_adicionales;
             
    
                $Articulo->estado = 1;

                if ($Articulo->save()) {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registros Creado';
                    $datos['request_data'] = $request->all();
                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al registrar';
                    $datos['request_data'] = $request->all();
                }
            
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos requeridos';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function modificar(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */

        if (empty($request->id_tipo_Articulo) || (int)$request->id_tipo_Articulo == 0) {
            $error['id_tipo_Articulo'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        if (empty($request->nombre) || trim($request->nombre) == '') {
            $error['nombre'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->apellido_paterno) || trim($request->apellido_paterno) == '') {
            $error['apellido_paterno'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        if (empty($request->apellido_materno) || trim($request->apellido_materno) == '') {
            $error['apellido_materno'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->rut) || trim($request->rut) == '') {
            $error['rut'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        /*
        if (empty($request->email) || trim($request->email) == '') {
            $error['email'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        */

        if (empty($request->direccion) || trim($request->direccion) == '') {
            $error['direccion'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->telefono) || trim($request->telefono) == '') {
            $error['telefono'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->fecha_nacimiento) || trim($request->fecha_nacimiento) == '') {
            $error['fecha_nacimiento'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        /*
        if (empty($request->Articulo) || trim($request->Articulo) == '') {
            $error['Articulo'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        */

        if ($campos_requeridos == 0) {

            $Articulo = Articulo::find($request->id);

            if (count($Articulo)) {

                if (!empty($request->id_tipo_Articulo))
                    $Articulo->id_tipo_Articulo = $request->id_tipo_Articulo;
                if (!empty($request->nombre))
                    $Articulo->nombre = $request->nombre;
                if (!empty($request->apellido_paterno))
                    $Articulo->apellido_paterno = $request->apellido_paterno;
                if (!empty($request->apellido_materno))
                    $Articulo->apellido_materno = $request->apellido_materno;
                if (!empty($request->rut))
                    $Articulo->rut = $request->rut;
                if (!empty($request->email))
                    $Articulo->email = $request->email;
                if (!empty($request->direccion))
                    $Articulo->direccion = $request->direccion;
                if (!empty($request->telefono))
                    $Articulo->telefono = $request->telefono;
                if (!empty($request->fecha_nacimiento))
                    $Articulo->fecha_nacimiento = $request->fecha_nacimiento;
                if (!empty($request->Articulo))
                    $Articulo->Articulo = $request->Articulo;

                if ($Articulo->save()) {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Modificado';
                    $datos['request_data'] = $request->all();
                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al Modificar';
                    $datos['request_data'] = $request->all();
                }
            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
                $datos['request_data'] = $request->all();
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function modificarClave(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */

        if (empty($request->password) || trim($request->password) == '') {
            $error['password'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if ((int)$request->id == 0) {
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }


        if ($campos_requeridos == 0) {

            $Articulo = Articulo::find($request->id);

            if (count($Articulo)) {
                if (!empty($request->password))
                    $Articulo->password = encrypt($request->password);


                if ($Articulo->save()) {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Modificado';
                    $datos['request_data'] = $request->all();
                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al Modificar';
                    $datos['request_data'] = $request->all();
                }
            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
                $datos['request_data'] = $request->all();
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function estado(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if (empty($request->id) || (int)$request->id == 0) {
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if ($request->estado == null) {
            $error['estado'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if ($campos_requeridos == 0) {

            $Articulo = Articulo::find($request->id);

            if (count($Articulo) > 0) {
                $Articulo->estado = $request->estado;

                if ($Articulo->save()) {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Actualizado';
                    $datos['request'] = $request->all();
                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al actualizar el registro';
                    $datos['request'] = $request->all();
                }

            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existe';
                $datos['request'] = $request->all();
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function login(Request $request)
    {

        $jwt = new JwtAuth();

        $datos = $jwt->login($request->user, $request->pass);

        return response($datos)->header('Content-Type', 'application/json');

    }

    public function recuperarClave(Request $request)
    {

        $datos = array();

        $estado = Articulo::where('email', $request->email)->get()->count();
        if($estado)
        {
            $datos['estado'] = 1;
            $datos['msg'] = 'Articulo registrado';

            /* ENVIO DE CORREO */
            $Articulo = Articulo::where('email', $request->email)->first();

            $datos['correo_enviado'] = $this->enviarCorreoClave($Articulo->nombre,$Articulo->email,$Articulo->telefono,$Articulo->password);
            /* FIN - ENVIO DE CORREO */

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Articulo no registrado';

        }

        return response($datos)->header('Content-type','application/json');

    }


    public function enviarCorreoClave($nombre,$email,$telefono,$password)
    {
        // Varios destinatarios
        $para  = $email; // atención a la coma
        $para .= 'info@bhstudios.com';

        // título
        $titulo = 'Recuperación de clave - Web';

        // mensaje
        $mensaje = '
            <html>
            <head>
              <title>Recuperar Clave Web</title>
            </head>
            <body>
              <p>Recuperar Clave Web</p>
              <table>
                <tr>
                  <td>Nombre:</td>
                  <td>'.$nombre.'</td>
                </tr>
                <tr>
                  <td>Email:</td>
                  <td>'.$email.'</td>
                </tr>
                <tr>
                  <td>Teléfono:</td>
                  <td>'.$telefono.'</td>
                </tr>
                <tr>
                  <td>Password:</td>
                  <td>'.decrypt($password).'</td>
                </tr>
              </table>
            </body>
            </html>
            ';

        // Para enviar un correo HTML, debe establecerse la cabecera Content-type
        $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
        $cabeceras .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

        // Cabeceras adicionales
        $cabeceras .= 'To: '.$nombre.' <'.$email.'>' . "\r\n";
        $cabeceras .= 'From: Web <info@bhstudios.com>' . "\r\n";
        //$cabeceras .= 'Cc: birthdayarchive@example.com' . "\r\n";
        //$cabeceras .= 'Bcc: birthdaycheck@example.com' . "\r\n";

        // Enviarlo
        if(mail($para, $titulo, $mensaje, $cabeceras)){
            return 1;
        }else{
            return 0;
        }
    }

    public function loginWeb(Request $request)
    {

        $jwt = new JwtAuth();

        $datos = $jwt->login_web($request->email, $request->pass);

        return response($datos)->header('Content-Type', 'application/json');

    }

    public function validarArticulo(Request $request)
    {
        $datos = array();

        $datos['estado'] = Articulo::where('Articulo', $request->Articulo)->get()->count();

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function validarEmail(Request $request)
    {
        $datos = array();

        $datos['estado'] = Articulo::where('email', $request->email)->get()->count();

        return response($datos)->header('Content-Type', 'application/json');
    }
}
