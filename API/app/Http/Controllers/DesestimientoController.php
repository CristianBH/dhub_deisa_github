<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Routing\Controller;
use App\Desestimiento;

class UnidadController extends Controller
{
    public function verRegistros(Request $request)
    {
        $datos = array();
        $filtros = array();
        
        if(!empty($request->id))
            $filtro[] = array('id',$request->id);
        if(!empty($request->id_empresa))
            $filtro[] = array('id_empresa',$request->id_empresa);
        if(!empty($request->id_proyecto))
            $filtro[] = array('id_proyecto',$request->id_proyecto);
        if(!empty($request->fecha_ingreso))
            $filtro[] = array('fecha_ingreso',$request->fecha_ingreso);

        
        $cant_reg = Desestimiento::where($filtros)->count();

        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            $registros = Desestimiento::where($filtro)->get();
        
            $datos['registros'] = $registros;

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }    
}
