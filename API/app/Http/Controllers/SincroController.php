<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use GuzzleHttp;
use App\Proyecto;
use App\Unidad;
use App\UnidadNeoflorida;
use App\UnidadStitchkin;
use App\Desestimiento;
use App\Descuento24D;

class SincroController extends Controller
{

    public function sincroUnidadesUrmeneta(Request $request)
    {
        //https://s4.simplify.cl/WS_UrmenetaGI_DH.asmx
        //366010033

        $datos = array();
        $error = array();
        $campos_requeridos = 0;
        $llave = env('API_LLAVE');
        $lotes = array();
        $unidad_sincro = array();

        $estados_api = array(
            'Libre' => 1,                     //Disponible
            'Pre-reservada' => 2,             //Pre-Reservado
            'Reservada sin informar' => 2,    //Pre-Reservado
            'Reservada preeval aprob' => 2,   //Pre-Reservado
            'Vendida promesada' => 3,         //Promesado
            'Reservada informada' => 5,       //Reserva Firmada
            'Bloqueado Broker' => 7,          //Bloqueado Broker
            'Pre-Reservado Broker' => 8,      //Pre-Reservado Broker
            'Bloqueada' => 9,                 //Bloqueado
            'Escriturada' => 4,               //Escriturada
        );

        $nombre_estados_api = array(
            1 => 'Disponible',
            2 => 'Pre-Reservado',
            3 => 'Promesado',
            4 => 'Escriturada',
            5 => 'Reserva Firmada',
            6 => 'Reserva Aprobada',
            7 => 'Bloqueado Broker',
            8 => 'Pre-Reservado Broker',
            9 => 'Bloqueado'
        );


        if ($campos_requeridos == 0) {

            $filtro_proyectos = array();
            $filtro_proyectos[]= array('estado',1);
            //fitro forzado proyecto
            if(isset($_GET['id'])){
                $filtro_proyectos[]= array('id',$_GET['id']);
            }

            $registros = Proyecto::where($filtro_proyectos)->get();

            if($registros->count()>0){
                foreach($registros as $clave => $valor){
                    if($valor->id_api>0){

                        $modulo = 'WS_UrmenetaGI_DH.asmx/';
                        $metodo = 'DH_ObtenerListaARTICULOS';

                        $data_r= array(
                            "Id_UNIDAD_DE_NEGOCIO" => $valor->id_api,
                            "llave" => $llave
                        );

                        $client = new GuzzleHttp\Client();
                        $response = $client->request('GET', env('API_ENDPOINT').$modulo.$metodo, [
                            'headers' => [
                                'Content-Type' => env('API_CONTENT_TYPE'),
                                'Authorization'=> env('API_AUTHORIZATION')
                            ],
                            'query' => $data_r
                        ]);
                        $body = $response->getBody();

                        $xml = simplexml_load_string($body->getContents());
                        $json = json_encode($xml);
                        $data_array = json_decode($json,true);

                        foreach($data_array["BC_ARTICULOS"] as $clave2 => $valor2){

                            $filtro_unidades = array();
                            $filtro_unidades[] = array('id_urmeneta',$valor2['ID']);

                            $lotes[] = $valor2['NUMERO_DE_LOTE'];

                            $registro_unidades = Unidad::where($filtro_unidades)->get();

                            if($registro_unidades->count()>0){
                                $unidad_sincro[] = $registro_unidades[0];

                                if($registro_unidades[0]->bloqueo_sincro==0){

                                    $registro_unidades[0]->precio_lista_original= $valor2['PRECIO_LISTA_ORIGINAL'];
                                    $registro_unidades[0]->precio_minimo_inmobiliaria= $valor2['PRECIO_MINIMO_INMOBILIARIA'];
                                    $registro_unidades[0]->precio_inmobiliaria= $valor2['PRECIO_INMOBILIARIA'];
                                    $registro_unidades[0]->precio_lista= $valor2['PRECIO_LISTA'];

                                    if(!empty($valor2['ART_CAT__TIPO']))
                                    $registro_unidades[0]->tipo = $valor2['ART_CAT__TIPO'];

                                    if(!empty($valor2['ART_CAT__MODELO']))
                                    $registro_unidades[0]->tipologia = $valor2['ART_CAT__MODELO'];

                                    if($valor2['PISO']){
                                        $registro_unidades[0]->piso= $valor2['PISO'];
                                    }
                                    if($valor2['CANT_DORMITORIOS']){
                                        $registro_unidades[0]->dormitorio= $valor2['CANT_DORMITORIOS'];
                                    }
                                    if($valor2['CANT_BANOS']){
                                        $registro_unidades[0]->bano= $valor2['CANT_BANOS'];
                                    }
                                    if($valor2['ORIENTACION']){
                                        $registro_unidades[0]->orientacion= $valor2['ORIENTACION'];
                                    }
                                    if($valor2['SUP_INTERIOR']){
                                        $registro_unidades[0]->sup_interio= $valor2['SUP_INTERIOR'];
                                    }
                                    if($valor2['SUP_TERRAZA']){
                                        $registro_unidades[0]->sup_terraza= $valor2['SUP_TERRAZA'];
                                    }
                                    if($valor2['SUP_JARDIN']){
                                        $registro_unidades[0]->sup_jardin= $valor2['SUP_JARDIN'];
                                    }
                                    if($valor2['SUP_AZOTEA']){
                                        $registro_unidades[0]->sup_azotea= $valor2['SUP_AZOTEA'];
                                    }
                                    if($valor2['SUP_UTIL']){
                                        $registro_unidades[0]->sup_util= $valor2['SUP_UTIL'];
                                    }
                                    if($valor2['SUP_LOGGIA']){
                                        $registro_unidades[0]->sup_loggia= $valor2['SUP_LOGGIA'];
                                    }

                                    if($valor2['SUP_TOTAL']){
                                        $registro_unidades[0]->sup_total= $valor2['SUP_TOTAL'];
                                    }
                                    if($valor2['EXT__VTA_FINANC_24D']){
                                        $registro_unidades[0]->vta_financ_24d = $valor2['EXT__VTA_FINANC_24D'];
                                    }
    

                                    if(!empty($valor2['VTA_LIN_VTA_ID'])){
                                        $registro_unidades[0]->id_negocio= $valor2['VTA_LIN_VTA_ID'];
                                    }
                                    if(!empty($valor2['VTA_LIN_VTA_WF_PRCS_EC_CLIENTE_TITULAR_NOMBRE_PARA_MOSTRAR'])){
                                        $registro_unidades[0]->nombre_cliente= $valor2['VTA_LIN_VTA_WF_PRCS_EC_CLIENTE_TITULAR_NOMBRE_PARA_MOSTRAR'];
                                    }
                                    if(!empty($valor2['VTA_LIN_VTA_WF_PRCS_EC_CLIENTE_TITULAR_MAIL1'])){
                                        $registro_unidades[0]->mail_cliente= $valor2['VTA_LIN_VTA_WF_PRCS_EC_CLIENTE_TITULAR_MAIL1'];
                                    }
                                    if(!empty($valor2['VTA_LIN_VTA_WF_PRCS_EC_CLIENTE_TITULAR_TELEFONO_CELULAR1'])){
                                        $registro_unidades[0]->telefono_cliente= $valor2['VTA_LIN_VTA_WF_PRCS_EC_CLIENTE_TITULAR_TELEFONO_CELULAR1'];
                                    }

                                    $registro_unidades[0]->estado_sincro=1;

                                    if(!empty($valor2['EXT__FECHA_PROMESA'])){
                                        $f = explode('-', $valor2['EXT__FECHA_PROMESA']);
                                        $registro_unidades[0]->fecha_promesa = $f[2].'-'.$f[1].'-'.$f[0];
                                    }else{
                                        $registro_unidades[0]->fecha_promesa = '0000-00-00';
                                    }
                                    if(!empty($valor2['EXT__FECHA_ESCRITURA'])){
                                        $f = explode('-', $valor2['EXT__FECHA_ESCRITURA']);
                                        $registro_unidades[0]->fecha_escritura = $f[2].'-'.$f[1].'-'.$f[0];
                                    }else{
                                        $registro_unidades[0]->fecha_escritura = '0000-00-00';
                                    }
                                    if(!empty($valor2['EXT__FECHA_RESERVA'])){
                                        $f = explode('-', $valor2['EXT__FECHA_RESERVA']);
                                        $registro_unidades[0]->fecha_reserva = $f[2].'-'.$f[1].'-'.$f[0];
                                    }else{
                                        $registro_unidades[0]->fecha_reserva = '0000-00-00';
                                    }
                                        
                                    $registro_unidades[0]->fecha_vencimineto_promesa = '0000-00-00';
                                    $registro_unidades[0]->fecha_entrega = '0000-00-00';

                                    
                                    if($valor2['EXT__VTA_FINANC_24D']=='Si'){
                                        $constante_precio = 0.9;
                                    }else{
                                        $constante_precio = 1;
                                    }

                                    //Municipal
                                    if((float) $valor2['SUP_TERRAZA']>0){
                                        $municipal_mts = (float) $valor2['SUP_UTIL'] + ((float) $valor2['SUP_TERRAZA'] / 2);
                                    }else{
                                        $municipal_mts = (float) $valor2['SUP_UTIL'];
                                    }
                                    
                                    //Precio venta
                                    if(($estados_api[$valor2['ESTADOS_ARTICULOS__NOMBRE']]==1) || ($estados_api[$valor2['ESTADOS_ARTICULOS__NOMBRE']]==7)){ 
                                        $acum_precio_uf = (float) $valor2['PRECIO_INMOBILIARIA'] * $constante_precio;
                                        $acum_precio_uf_sin_dscto = (float) $valor2['PRECIO_INMOBILIARIA'];
                                    }else{                                

                                        if((float)$valor2['PRECIO_VENTA']>0){
                                            $acum_precio_uf = (float) $valor2['PRECIO_VENTA'] * $constante_precio;
                                            $acum_precio_uf_sin_dscto = (float) $valor2['PRECIO_VENTA'];
                                        }else{
                                            $acum_precio_uf = (float) $valor2['PRECIO_INMOBILIARIA'] * $constante_precio;
                                            $acum_precio_uf_sin_dscto = (float) $valor2['PRECIO_INMOBILIARIA'];
                                        }
                                    }
                                    $registro_unidades[0]->precio_uf = $acum_precio_uf;
                                    $registro_unidades[0]->precio_uf_simu = $acum_precio_uf;
                                    $registro_unidades[0]->precio_uf_sin_dscto = $acum_precio_uf_sin_dscto;

                                    //UFmt2
                                    if((float) $acum_precio_uf>0 ){
                                        if($municipal_mts>0){
                                            $registro_unidades[0]->uf_mt2 = (float) $acum_precio_uf / (float) $municipal_mts;
                                        }else{
                                            $registro_unidades[0]->uf_mt2 = 0;
                                        }
                                        
                                    }else{
                                        $registro_unidades[0]->uf_mt2 = 0;
                                    }

                                    $jerarquia = array( '1' => '1',
                                                        '2' => '2',
                                                        '3' => '5',
                                                        '4' => '6',
                                                        '5' => '4',
                                                        '6' => '3',
                                                        '7' => '1',
                                                        '8' => '2',
                                                        '9' => '1',
                                                    );
                                    if( ((int)$jerarquia[$estados_api[$valor2['ESTADOS_ARTICULOS__NOMBRE']]]=='1') && (((int)$registro_unidades[0]->estado_unidad==3)||((int)$registro_unidades[0]->estado_unidad==4))){//DESESTIMIENTO
                                        $desestimiento_nuevo = new Desestimiento();
                                        $desestimiento_nuevo->id_empresa = $valor->id_empresa;
                                        $desestimiento_nuevo->id_proyecto = $valor->id;
                                        $desestimiento_nuevo->id_unidad_dash = $registro_unidades[0]->id;
                                        $desestimiento_nuevo->valor = $acum_precio_uf;
                                        $desestimiento_nuevo->save();
                                    }
                                    if(($valor2['ART_CAT__TIPO']=='Departamento') && ($registro_unidades[0]->estado_unidad != $estados_api[$valor2['ESTADOS_ARTICULOS__NOMBRE']])){
                                        $data_envio = array(
                                            'idfunction'     => 1,
                                            'unidad'         => $valor2['ART_CAT__TIPO'].' '.$valor2['NUMERO_DE_LOTE'],
                                            'proyecto'       => $valor['nombre'],
                                            'estado_ant'     => $registro_unidades[0]->estado_unidad,
                                            'estado_ant_txt' => $registro_unidades[0]->estado_texto,
                                            'estado_sig'     => $estados_api[$valor2['ESTADOS_ARTICULOS__NOMBRE']],
                                            'estado_sig_txt' => $valor2['ESTADOS_ARTICULOS__NOMBRE'],
                                            'correo_envio'   => array('faros@santolaya.cl','igarcia@santolaya.cl')   
                                        );
                                        $url = 'https://datahunter.cl/sistema/lib/modulos/dash_deisa_santolaya/modulo.php';
                                        $header = ['Content-type: application/json'];
                                        $ch = curl_init();
                                        curl_setopt($ch, CURLOPT_URL, $url);
                                        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
                                        curl_setopt($ch, CURLOPT_POST, true);
                                        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_envio));
                                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                        //Execute request
                                        $result_string = curl_exec($ch);
                                        $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

                                        $union_resp = array('resultado'=>json_decode($result_string), 'status'=>$status_code);
                                    }
                                    $registro_unidades[0]->estado_unidad = $estados_api[$valor2['ESTADOS_ARTICULOS__NOMBRE']];
                                    $registro_unidades[0]->estado_texto = $nombre_estados_api[$estados_api[$valor2['ESTADOS_ARTICULOS__NOMBRE']]];

                                    $registro_unidades[0]->test_resultado_sincro = '';
                                    
                                    $registro_unidades[0]->save();
                                }
                            }else{

                                $registro_nuevo = new Unidad();

                                $registro_nuevo->id_urmeneta = $valor2['ID'];
                                $registro_nuevo->id_proyecto = $valor->id;
                                $registro_nuevo->numeto_depto = $valor2['NUMERO_DE_LOTE'];
                                if(!empty($valor2['ART_CAT__TIPO']))
                                $registro_nuevo->tipo = $valor2['ART_CAT__TIPO'];
                                if(!empty($valor2['ART_CAT__MODELO']))
                                $registro_nuevo->tipologia = $valor2['ART_CAT__MODELO'];
                                $registro_nuevo->estado_texto = $nombre_estados_api[$estados_api[$valor2['ESTADOS_ARTICULOS__NOMBRE']]];

                                $registro_nuevo->precio_lista_original = $valor2['PRECIO_LISTA_ORIGINAL'];
                                $registro_nuevo->precio_minimo_inmobiliaria = $valor2['PRECIO_MINIMO_INMOBILIARIA'];
                                $registro_nuevo->precio_inmobiliaria = $valor2['PRECIO_INMOBILIARIA'];
                                $registro_nuevo->precio_lista = $valor2['PRECIO_LISTA'];
                                $registro_nuevo->vta_financ_24d = $valor2['EXT__VTA_FINANC_24D'];
                                

                                

                                $registro_nuevo->piso = $valor2['PISO'];
                                if(!empty($valor2['CANT_DORMITORIOS']))
                                    $registro_nuevo->dormitorio = $valor2['CANT_DORMITORIOS'];
                                else
                                    $registro_nuevo->dormitorio = 0;
                                if(!empty($valor2['CANT_BANOS']))
                                    $registro_nuevo->bano = $valor2['CANT_BANOS'];
                                else
                                    $registro_nuevo->bano = 0;
                                if(!empty($valor2['ORIENTACION']))
                                    $registro_nuevo->orientacion = '';
                                else
                                    $registro_nuevo->orientacion = 0;

                                $registro_nuevo->sup_interio = $valor2['SUP_INTERIOR'];
                                $registro_nuevo->sup_terraza = $valor2['SUP_TERRAZA'];
                                $registro_nuevo->sup_jardin = $valor2['SUP_JARDIN'];
                                $registro_nuevo->sup_azotea = $valor2['SUP_AZOTEA'];
                                $registro_nuevo->sup_util = $valor2['SUP_UTIL'];
                                $registro_nuevo->sup_loggia = $valor2['SUP_LOGGIA'];
                                $registro_nuevo->sup_total = $valor2['SUP_TOTAL'];


                                if(!empty($valor2['EXT__FECHA_PROMESA'])){
                                    $f = explode('-', $valor2['EXT__FECHA_PROMESA']);
                                    $registro_nuevo->fecha_promesa = $f[2].'-'.$f[1].'-'.$f[0];
                                }else{
                                    $registro_nuevo->fecha_promesa = '0000-00-00';
                                }
                                if(!empty($valor2['EXT__FECHA_ESCRITURA'])){
                                    $f = explode('-', $valor2['EXT__FECHA_ESCRITURA']);
                                    $registro_nuevo->fecha_escritura = $f[2].'-'.$f[1].'-'.$f[0];
                                }else{
                                    $registro_nuevo->fecha_escritura = '0000-00-00';
                                }
                                if(!empty($valor2['EXT__FECHA_RESERVA'])){
                                    $f = explode('-', $valor2['EXT__FECHA_RESERVA']);
                                    $registro_nuevo->fecha_reserva = $f[2].'-'.$f[1].'-'.$f[0];
                                }else{
                                    $registro_nuevo->fecha_reserva = '0000-00-00';
                                }
                                
                                    
                                $registro_nuevo->fecha_vencimineto_promesa = '0000-00-00';
                                $registro_nuevo->fecha_entrega = '0000-00-00';

                                $registro_nuevo->estado_nuevo = 1;

                                $registro_nuevo->estado_unidad = $estados_api[$valor2['ESTADOS_ARTICULOS__NOMBRE']];


                                if($valor2['EXT__VTA_FINANC_24D']=='Si'){
                                    $constante_precio = 0.9;
                                }else{
                                    $constante_precio = 1;
                                }

                                //Municipal
                                if((float) $valor2['SUP_TERRAZA']>0){
                                    $municipal_mts = (float) $valor2['SUP_UTIL'] + ((float) $valor2['SUP_TERRAZA'] / 2);
                                }else{
                                    $municipal_mts = (float) $valor2['SUP_UTIL'];
                                }
                                
                                //Precio venta
                                if(($estados_api[$valor2['ESTADOS_ARTICULOS__NOMBRE']]==1) || ($estados_api[$valor2['ESTADOS_ARTICULOS__NOMBRE']]==7)){ 
                                    $acum_precio_uf = (float) $valor2['PRECIO_INMOBILIARIA'] * $constante_precio;
                                    $acum_precio_uf_sin_dscto = (float) $valor2['PRECIO_INMOBILIARIA'];
                                }else{                                

                                    if((float)$valor2['PRECIO_VENTA']>0){
                                        $acum_precio_uf = (float) $valor2['PRECIO_VENTA'] * $constante_precio;
                                        $acum_precio_uf_sin_dscto = (float) $valor2['PRECIO_VENTA'];
                                    }else{
                                        $acum_precio_uf = (float) $valor2['PRECIO_INMOBILIARIA'] * $constante_precio;
                                        $acum_precio_uf_sin_dscto = (float) $valor2['PRECIO_INMOBILIARIA'];
                                    }
                                }
                                $registro_nuevo->precio_uf = $acum_precio_uf;
                                $registro_nuevo->precio_uf_simu = $acum_precio_uf;
                                $registro_nuevo->precio_uf_sin_dscto = $acum_precio_uf_sin_dscto;

                                //UFmt2
                                if((float) $acum_precio_uf>0 ){
                                    if($municipal_mts>0){
                                        $registro_nuevo->uf_mt2 = (float) $acum_precio_uf / (float) $municipal_mts;
                                    }else{
                                        $registro_nuevo->uf_mt2 = 0;
                                    }
                                    
                                }else{
                                    $registro_nuevo->uf_mt2 = 0;
                                }
                                $registro_nuevo->test_resultado_sincro = '';
                                
                                $registro_nuevo->estado_sincro = 1;
                                $registro_nuevo->estado = 1;
                                $registro_nuevo->save();
                            }

                        }

                        $registros[$clave]->fecha_ultima_sincro = date("Y-m-d H:i:s");
                        $registros[$clave]->save();
                    }
                }
                
            }

            //$datos['response'] = $data_array;
            //$datos['lotes'] =  $lotes;
            
            $datos['reason_phrase'] = $response->getReasonPhrase();
            $datos['code'] = $response->getStatusCode();
            $datos['unidades'] =  $unidad_sincro;
            
            $datos['estado'] = 1;

        }else{
            $datos['estado'] = 0;
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }


        return response($datos)->header('Content-Type', 'application/json');
    }

    public function sincroUnidadesStitchkin(Request $request)
    {

        $datos = array();
        $error = array();
        $campos_requeridos = 0;
        $lotes = array();
        $unidad_sincro = array();

        $estados_api = array(
            'Libre' => 1,                     //Disponible
            'Pre-reservada' => 2,             //Pre-Reservado
            'Reservada sin informar' => 2,    //Pre-Reservado
            'Reservada preeval aprob' => 2,   //Pre-Reservado
            'Vendida promesada' => 3,         //Promesado
            'Reservada informada' => 5,       //Reserva Firmada
            'Bloqueado Broker' => 7,          //Bloqueado Broker
            'Pre-Reservado Broker' => 8,      //Pre-Reservado Broker
            'Bloqueada' => 9,                 //Bloqueado
            'Escriturada' => 4,               //Escriturada
        );

        $array_id_proy = array(
            'ALTO RODEO' => 26,
            'EDIFICIO LA ESPUELA' => 27,
            'EDIFICIO LAS CONDES 7017' => 28,
            'EDIFICIO LAS CONDES 7039' => 28,
            'EDIFICIO NOVUS' => 29,
            'EDIFICIO NOVUS TORRE E' => 30,
            'EDIFICIO PEDRO DE VALDIVIA 2765' => 31,
            'ELEUTERIO RAMIREZ 645' => 32,
            'RODRIGO DE ARAYA 1410' => 33,
            'VICUÑA MACKENNA 1194' => 34,
            'EDIFICIO NOVUS TORRE G' => 44,
        );


        if ($campos_requeridos == 0) {

            $filtro_stitchkin = array();
            $filtro_stitchkin[]= array('estado', 0);

            $registros = UnidadStitchkin::where($filtro_stitchkin)->get();

            
            if($registros->count()>0){
                foreach($registros as $clave => $valor){

                    $filtro_unidades = array();
                    $filtro_unidades[] = array('numeto_depto', $valor['numeto_depto']);
                    $filtro_unidades[] = array('tipo', $valor['tipo']);
                    $filtro_unidades[] = array('id_proyecto', $array_id_proy[$valor['proyecto']]);

                    $registro_unidades = Unidad::where($filtro_unidades)->get();

                    if($registro_unidades->count()>0){
                        
                        if($valor['vta_financ_24d']=='Si'){
                            $constante_precio = 0.9;
                        }else{
                            $constante_precio = 1;
                        }

                        //precio_uf
                        $acum_precio_uf = (float) $valor['precio_lista'] * $constante_precio;
                        $acum_precio_uf_sin_dscto = (float) $valor['precio_lista'];

                        if($valor['precio_uf']>0){
                            $registro_unidades[0]->precio_uf = $valor['precio_uf'];
                        }else{
                            $registro_unidades[0]->precio_uf = $acum_precio_uf;
                        }
                        
                        $registro_unidades[0]->precio_uf_sin_dscto = $acum_precio_uf_sin_dscto;

                        $registro_unidades[0]->precio_lista_original = $valor['precio_lista_original'];
                        $registro_unidades[0]->precio_minimo_inmobiliaria = $valor['precio_minimo_inmobiliaria'];
                        $registro_unidades[0]->precio_inmobiliaria = $valor['precio_inmobiliaria'];
                        $registro_unidades[0]->precio_lista = $valor['precio_lista'];

                        $registro_unidades[0]->tipo = $valor['tipo'];
                        $registro_unidades[0]->vta_financ_24d = $valor['vta_financ_24d'];

                        if(($valor['estado_texto']=='DISPONIBLE') && (($registro_unidades[0]->estado_unidad==3) || ($registro_unidades[0]->estado_unidad==4))){
                            $desestimiento_nuevo = new Desestimiento();
                            $desestimiento_nuevo->id_empresa = 3;
                            $desestimiento_nuevo->id_proyecto = $array_id_proy[$valor['proyecto']];
                            $desestimiento_nuevo->id_unidad_dash = $registro_unidades[0]->id;
                            $desestimiento_nuevo->valor = $acum_precio_uf;
                            $desestimiento_nuevo->save();
                        }
                        
                        switch($valor['estado_texto']){
                            case 'DISPONIBLE':
                                $registro_unidades[0]->estado_texto = 'Disponible';
                                $registro_unidades[0]->estado_unidad = 1;
                            break;
                            case 'RESERVADO':
                                $registro_unidades[0]->estado_texto = 'Reserva Aprobada';
                                $registro_unidades[0]->estado_unidad = 6;
                            break;
                            case 'VENDIDO':
                                if($valor['fecha_escritura']=='0000-00-00'){
                                    $registro_unidades[0]->estado_texto = 'Promesado';
                                    $registro_unidades[0]->estado_unidad = 3;
                                }else{
                                    $registro_unidades[0]->estado_texto = 'Escriturada';
                                    $registro_unidades[0]->estado_unidad = 4;
                                } 
                            break;
                            default:
                                $registro_unidades[0]->estado_texto = 'Disponible';
                                $registro_unidades[0]->estado_unidad = 1;
                            break;
                        }
                        
                        $registro_unidades[0]->piso = $valor['piso'];
                        $registro_unidades[0]->tipologia = $valor['dormitorio'].'D+'.$valor['bano'].'B';
                        $registro_unidades[0]->dormitorio = $valor['dormitorio'];
                        $registro_unidades[0]->bano = $valor['bano'];
                        $registro_unidades[0]->orientacion = $valor['orientacion'];
                        $registro_unidades[0]->sup_interio = $valor['sup_interio'];
                        $registro_unidades[0]->sup_terraza = $valor['sup_terraza'];
                        $registro_unidades[0]->sup_jardin = $valor['sup_jardin'];
                        $registro_unidades[0]->sup_azotea = $valor['sup_azotea'];
                        $registro_unidades[0]->sup_util = $valor['sup_util'];
                        $registro_unidades[0]->sup_loggia = $valor['sup_loggia'];
                        $registro_unidades[0]->sup_total = $valor['sup_total'];

                        $registro_unidades[0]->fecha_reserva = $valor['fecha_reserva'];
                        $registro_unidades[0]->fecha_promesa = $valor['fecha_promesa'];
                        $registro_unidades[0]->fecha_escritura = $valor['fecha_escritura'];

                        
                        //Municipal
                        if((float) $valor['sup_terraza']>0){
                            $municipal_mts = (float) $valor['sup_util'] + ((float) $valor['sup_terraza'] / 2);
                        }else{
                            $municipal_mts = (float) $valor['sup_util'];
                        }
                        //UFmt2
                        if((float) $acum_precio_uf>0 ){
                            if($municipal_mts>0){
                                $registro_unidades[0]->uf_mt2 =round( (float) $acum_precio_uf / (float) $municipal_mts, 2);
                            }else{
                                $registro_unidades[0]->uf_mt2 = 0;
                            }
                        }else{
                            $registro_unidades[0]->uf_mt2 = 0;
                        }
         
                        $unidad_sincro[] = $registro_unidades[0];
                        $registro_unidades[0]->save();
                        
                        $registros[$clave]->estado = 1;
                        $registros[$clave]->save();
                    }else{
                        
                        $registro_nuevo = new Unidad();

                        $registro_nuevo->id_proyecto = $array_id_proy[$valor['proyecto']];
                        $registro_nuevo->numeto_depto = $valor['numeto_depto'];

                        if($valor['vta_financ_24d']=='Si'){
                            $constante_precio = 0.9;
                        }else{
                            $constante_precio = 1;
                        }

                        //precio_uf
                        $acum_precio_uf = (float) $valor['precio_lista'] * $constante_precio;
                        $acum_precio_uf_sin_dscto = (float) $valor['precio_lista'];

                        if($valor['precio_uf']>0){
                            $registro_nuevo->precio_uf = $valor['precio_uf'];
                        }else{
                            $registro_nuevo->precio_uf = $acum_precio_uf;
                        }

                        $registro_nuevo->precio_uf = $acum_precio_uf;
                        $registro_nuevo->precio_uf_sin_dscto = $acum_precio_uf_sin_dscto;

                        $registro_nuevo->precio_lista_original = $valor['precio_lista_original'];
                        $registro_nuevo->precio_minimo_inmobiliaria = $valor['precio_minimo_inmobiliaria'];
                        $registro_nuevo->precio_inmobiliaria = $valor['precio_inmobiliaria'];
                        $registro_nuevo->precio_lista = $valor['precio_lista'];

                        $registro_nuevo->tipo = $valor['tipo'];
                        $registro_nuevo->vta_financ_24d = $valor['vta_financ_24d'];

                        switch($valor['estado_texto']){
                            case 'DISPONIBLE':
                                $registro_nuevo->estado_texto = 'Disponible';
                                $registro_nuevo->estado_unidad = 1;
                            break;
                            case 'RESERVADO':
                                $registro_nuevo->estado_texto = 'Reserva Aprobada';
                                $registro_nuevo->estado_unidad = 6;
                            break;
                            case 'VENDIDO':
                                if($valor['fecha_escritura']=='0000-00-00'){
                                    $registro_nuevo->estado_texto = 'Promesado';
                                    $registro_nuevo->estado_unidad = 3;
                                }else{
                                    $registro_nuevo->estado_texto = 'Escriturada';
                                    $registro_nuevo->estado_unidad = 4;
                                } 
                            break;
                            default:
                                $registro_nuevo->estado_texto = 'Disponible';
                                $registro_nuevo->estado_unidad = 1;
                            break;
                        }
                        
                        $registro_nuevo->piso = $valor['piso'];
                        $registro_nuevo->tipologia = $valor['dormitorio'].'D+'.$valor['bano'].'B';
                        $registro_nuevo->dormitorio = $valor['dormitorio'];
                        $registro_nuevo->bano = $valor['bano'];
                        $registro_nuevo->orientacion = $valor['orientacion'];
                        $registro_nuevo->sup_interio = $valor['sup_interio'];
                        $registro_nuevo->sup_terraza = $valor['sup_terraza'];
                        $registro_nuevo->sup_jardin = $valor['sup_jardin'];
                        $registro_nuevo->sup_azotea = $valor['sup_azotea'];
                        $registro_nuevo->sup_util = $valor['sup_util'];
                        $registro_nuevo->sup_loggia = $valor['sup_loggia'];
                        $registro_nuevo->sup_total = $valor['sup_total'];

                        $registro_nuevo->fecha_reserva = $valor['fecha_reserva'];
                        $registro_nuevo->fecha_promesa = $valor['fecha_promesa'];
                        $registro_nuevo->fecha_escritura = $valor['fecha_escritura'];

                        
                        //Municipal
                        if((float) $valor['sup_terraza']>0){
                            $municipal_mts = (float) $valor['sup_util'] + ((float) $valor['sup_terraza'] / 2);
                        }else{
                            $municipal_mts = (float) $valor['sup_util'];
                        }
                        //UFmt2
                        if((float) $acum_precio_uf>0 ){
                            if($municipal_mts>0){
                                $registro_nuevo->uf_mt2 = (float) $acum_precio_uf / (float) $municipal_mts;
                            }else{
                                $registro_nuevo->uf_mt2 = 0;
                            }
                        }else{
                            $registro_nuevo->uf_mt2 = 0;
                        }
                        
                        
                        $registro_nuevo->estado_sincro = 1;
                        $registro_nuevo->estado = 1;
                        
                        $unidad_sincro[] = $registro_nuevo;
                        $registro_nuevo->save();

                        $registros[$clave]->estado = 1;
                        $registros[$clave]->save();
                    }
                }
            }
           

            $datos['estado'] = 1;
            $datos['unidades'] =  $unidad_sincro;

        }else{
            $datos['estado'] = 0;
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }


        return response($datos)->header('Content-Type', 'application/json');
    }

    public function sincroUnidadesNeoflorida(Request $request)
    {

        $datos = array();
        $error = array();
        $campos_requeridos = 0;
        $lotes = array();
        $unidad_sincro = array();

        if ($campos_requeridos == 0) {

            $filtro = array();
            $filtro[]= array('estado_sincro', 0);

            $registros = UnidadNeoflorida::where($filtro)->get();

            
            if($registros->count()>0){
                foreach($registros as $clave => $valor){

                    $filtro_unidades = array();
                    $filtro_unidades[] = array('numeto_depto', $valor['numeto_depto']);
                    $filtro_unidades[] = array('tipo', $valor['tipo']);
                    $filtro_unidades[] = array('id_proyecto', $valor['proyecto']);

                    $registro_unidades = Unidad::where($filtro_unidades)->get();

                    if($registro_unidades->count()>0){
                        
                        if($valor['vta_financ_24d']=='Si'){
                            $constante_precio = 0.9;
                        }else{
                            $constante_precio = 1;
                        }

                        //precio_uf
                        $acum_precio_uf = (float) $valor['precio_lista_original'] * $constante_precio;
                        $acum_precio_uf_sin_dscto = (float) $valor['precio_lista_original'];

                        $registro_unidades[0]->precio_uf = $acum_precio_uf;
                        $registro_unidades[0]->precio_uf_sin_dscto = $acum_precio_uf_sin_dscto;

                        $registro_unidades[0]->precio_lista_original = $valor['precio_lista_original'];
                        $registro_unidades[0]->precio_minimo_inmobiliaria = $valor['precio_minimo_inmobiliaria'];
                        $registro_unidades[0]->precio_inmobiliaria = $valor['precio_inmobiliaria'];
                        $registro_unidades[0]->precio_lista = $valor['precio_lista'];

                        $registro_unidades[0]->tipo = $valor['tipo'];
                        $registro_unidades[0]->vta_financ_24d = $valor['vta_financ_24d'];

                        if(($valor['estado_texto']=='Disponible') && (($registro_unidades[0]->estado_unidad==3) || ($registro_unidades[0]->estado_unidad==4))){
                            $desestimiento_nuevo = new Desestimiento();
                            $desestimiento_nuevo->id_empresa = 3;
                            $desestimiento_nuevo->id_proyecto = $valor['proyecto'];
                            $desestimiento_nuevo->id_unidad_dash = $registro_unidades[0]->id;
                            $desestimiento_nuevo->valor = $acum_precio_uf;
                            $desestimiento_nuevo->save();
                        }
                        
                        $registro_unidades[0]->estado_texto = $valor['estado_texto'];
                        $registro_unidades[0]->estado_unidad = $valor['estado'];
                        
                        $registro_unidades[0]->piso = $valor['piso'];
                        if($valor['tipologia']==''){
                            $registro_unidades[0]->tipologia = $valor['dormitorio'].'D+'.$valor['bano'].'B';
                        }else{
                            $registro_unidades[0]->tipologia = $valor['tipologia'];
                        }
                        
                        

                        $registro_unidades[0]->dormitorio = $valor['dormitorio'];
                        $registro_unidades[0]->bano = $valor['bano'];
                        $registro_unidades[0]->orientacion = $valor['orientacion'];
                        $registro_unidades[0]->sup_interio = $valor['sup_interio'];
                        $registro_unidades[0]->sup_terraza = $valor['sup_terraza'];
                        $registro_unidades[0]->sup_jardin = $valor['sup_jardin'];
                        $registro_unidades[0]->sup_azotea = $valor['sup_azotea'];
                        $registro_unidades[0]->sup_util = $valor['sup_util'];
                        $registro_unidades[0]->sup_loggia = $valor['sup_loggia'];
                        $registro_unidades[0]->sup_total = $valor['sup_total'];

                        $registro_unidades[0]->fecha_reserva = $valor['fecha_reserva'];
                        $registro_unidades[0]->fecha_promesa = $valor['fecha_promesa'];
                        $registro_unidades[0]->fecha_escritura = $valor['fecha_escritura'];

                        
                        //Municipal
                        if((float) $valor['sup_terraza']>0){
                            $municipal_mts = (float) $valor['sup_util'] + ((float) $valor['sup_terraza'] / 2);
                        }else{
                            $municipal_mts = (float) $valor['sup_util'];
                        }
                        //UFmt2
                        if((float) $acum_precio_uf>0 ){
                            if($municipal_mts>0){
                                $registro_unidades[0]->uf_mt2 =round( (float) $acum_precio_uf / (float) $municipal_mts, 2);
                            }else{
                                $registro_unidades[0]->uf_mt2 = 0;
                            }
                        }else{
                            $registro_unidades[0]->uf_mt2 = 0;
                        }
         
                        $unidad_sincro[] = $registro_unidades[0];
                        $registro_unidades[0]->save();
                        
                        $registros[$clave]->estado_sincro = 1;
                        $registros[$clave]->save();
                    }else{
                        
                        $registro_nuevo = new Unidad();

                        $registro_nuevo->id_proyecto = $valor['proyecto'];
                        $registro_nuevo->numeto_depto = $valor['numeto_depto'];

                        if($valor['vta_financ_24d']=='Si'){
                            $constante_precio = 0.9;
                        }else{
                            $constante_precio = 1;
                        }

                        //precio_uf
                        $acum_precio_uf = (float) $valor['precio_lista_original'] * $constante_precio;
                        $acum_precio_uf_sin_dscto = (float) $valor['precio_lista_original'];

                        $registro_nuevo->precio_uf = $acum_precio_uf;
                        $registro_nuevo->precio_uf_sin_dscto = $acum_precio_uf_sin_dscto;

                        $registro_nuevo->precio_lista_original = $valor['precio_lista_original'];
                        $registro_nuevo->precio_minimo_inmobiliaria = $valor['precio_minimo_inmobiliaria'];
                        $registro_nuevo->precio_inmobiliaria = $valor['precio_inmobiliaria'];
                        $registro_nuevo->precio_lista = $valor['precio_lista'];

                        $registro_nuevo->tipo = $valor['tipo'];
                        $registro_nuevo->vta_financ_24d = $valor['vta_financ_24d'];

                        $registro_nuevo->estado_texto = $valor['estado_texto'];
                        $registro_nuevo->estado_unidad = $valor['estado'];
                        
                        $registro_nuevo->piso = $valor['piso'];
                        if($valor['tipologia']==''){
                            $registro_nuevo->tipologia = $valor['dormitorio'].'D+'.$valor['bano'].'B';
                        }else{
                            $registro_nuevo->tipologia = $valor['tipologia'];
                        }
                        $registro_nuevo->dormitorio = $valor['dormitorio'];
                        $registro_nuevo->bano = $valor['bano'];
                        $registro_nuevo->orientacion = $valor['orientacion'];
                        $registro_nuevo->sup_interio = $valor['sup_interio'];
                        $registro_nuevo->sup_terraza = $valor['sup_terraza'];
                        $registro_nuevo->sup_jardin = $valor['sup_jardin'];
                        $registro_nuevo->sup_azotea = $valor['sup_azotea'];
                        $registro_nuevo->sup_util = $valor['sup_util'];
                        $registro_nuevo->sup_loggia = $valor['sup_loggia'];
                        $registro_nuevo->sup_total = $valor['sup_total'];

                        $registro_nuevo->fecha_reserva = $valor['fecha_reserva'];
                        $registro_nuevo->fecha_promesa = $valor['fecha_promesa'];
                        $registro_nuevo->fecha_escritura = $valor['fecha_escritura'];

                        
                        //Municipal
                        if((float) $valor['sup_terraza']>0){
                            $municipal_mts = (float) $valor['sup_util'] + ((float) $valor['sup_terraza'] / 2);
                        }else{
                            $municipal_mts = (float) $valor['sup_util'];
                        }
                        //UFmt2
                        if((float) $acum_precio_uf>0 ){
                            if($municipal_mts>0){
                                $registro_nuevo->uf_mt2 = (float) $acum_precio_uf / (float) $municipal_mts;
                            }else{
                                $registro_nuevo->uf_mt2 = 0;
                            }
                        }else{
                            $registro_nuevo->uf_mt2 = 0;
                        }
                        
                        
                        $registro_nuevo->estado_sincro = 1;
                        $registro_nuevo->estado = 1;
                        
                        $unidad_sincro[] = $registro_nuevo;
                        $registro_nuevo->save();

                        $registros[$clave]->estado_sincro = 1;
                        $registros[$clave]->save();
                    }
                }
            }
           

            $datos['estado'] = 1;
            $datos['unidades'] =  $unidad_sincro;

        }else{
            $datos['estado'] = 0;
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }


        return response($datos)->header('Content-Type', 'application/json');
    }

    public function encriptar_pass(Request $request){
        $datos = array();
        // $datos['pass'] = encrypt($request);
        $datos['pass'] = $request->input("pass");
        $datos['pass2'] = encrypt($request->input("pass"));

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function decriptar_pass(Request $request){
        $datos = array();
        // $datos['pass'] = encrypt($request);
        $datos['pass'] = $request->input("pass");
        $datos['pass2'] = Crypt::decrypt($request->input("pass"));

        return response($datos)->header('Content-Type', 'application/json');
    }
    

    public function sincroUnidadesMobysuite(Request $request){
        //https://s4.simplify.cl/WS_UrmenetaGI_DH.asmx
        //366010033

        $datos = array();
        $error = array();
        $campos_requeridos = 0;
        $uName = '';
        $uPass = '';
        $urlname = '';
        $unidad_sincro = array();
        $unidad_sincro_nuevo = array();

        $estados_api = array(
            'DISPONIBLE' => 1,      //Disponible
            'PROMESADO' => 3,       //Promesado
            'RESERVADO' => 5,       //Reserva Firmada
            'ESCRITURADO' => 4,     //Escriturada
            'REVISION' => 2,        //Pre-Reservado
            'POSTVENTA' => 4,        //Escriturada
            'ENTREGADO' => 4,        //Escriturada
        );

        $nombre_estados_api = array(
            1 => 'Disponible',
            2 => 'Pre-Reservado',
            3 => 'Promesado',
            4 => 'Escriturada',
            5 => 'Reserva Firmada',
            6 => 'Reserva Aprobada',
            7 => 'Bloqueado Broker',
            8 => 'Pre-Reservado Broker',
            9 => 'Bloqueado'
        );


        if ($campos_requeridos == 0) {

            $filtro_proyectos = array();
            $filtro_proyectos[]= array('estado',1);
            //fitro forzado proyecto
            if(isset($_GET['id'])){
                $filtro_proyectos[]= array('id',$_GET['id']);
            }

            $registros = Proyecto::where($filtro_proyectos)->get();

            if($registros->count()>0){
                foreach($registros as $clave => $valor){
                    if($valor->id_api_mobysuite>0){
                        $uName = $valor->name_api_mobysuite;
                        $uPass = $valor->pass_api_mobysuite;
                        $urlname = $valor->urlname_api_mobysuite;

                        $client = new GuzzleHttp\Client();
                        $response = $client->request('GET', 'http://'.$urlname.'.mobysuite.com/mobysuite/listAllAssets',[
                            'query' => array(
                                "uName" => $uName,
                                "uPass" => $uPass,
                                "project" => $valor->id_api_mobysuite
                            )
                        ]);

                        $unidades_mobysuite = json_decode($response->getBody(), JSON_OBJECT_AS_ARRAY);                        
                        
                        foreach($unidades_mobysuite as $clave2 => $valor2){
                        
                            $filtro_unidades = array();
                            // $filtro_unidades[] = array('numeto_depto', $valor2['numeroDeBien']);
                            $filtro_unidades[] = array('id_proyecto', $registros[$clave]->id);
                            $filtro_unidades[] = array('id_mobysuite', $valor2['id']);

                            $registro_unidades = Unidad::where($filtro_unidades)->get();
                            
                            if($registro_unidades->count()>0){
                                //$unidad_sincro[] = $registro_unidades[0];
                                //$unidad_sincro[] = $valor2;

                                $registro_unidades[0]->id_mobysuite= $valor2['id'];
                                if($registro_unidades[0]->bloqueo_sincro==0){

                                    // if(isset($valor2['valorListaOriginal'])){
                                    //     $registro_unidades[0]->precio_lista_original= $valor2['valorListaOriginal'];
                                    //     $registro_unidades[0]->precio_inmobiliaria= $valor2['valorListaOriginal'];
                                    // }
                                    // if(isset($valor2['valorBase'])){
                                    //     $registro_unidades[0]->precio_minimo_inmobiliaria= $valor2['valorBase'];
                                    // }
                                    // if(isset($valor2['valorLista'])){
                                    //     $registro_unidades[0]->precio_lista= $valor2['valorLista'];
                                    // }
                                    
                                    if(isset($valor2['tipoBien'])){
                                        $registro_unidades[0]->tipo = ucfirst(strtolower($valor2['tipoBien']));
                                    }
                                    if(isset($valor2['tipo'])){
                                        $registro_unidades[0]->tipologia = $valor2['tipo'];
                                    }
                                    if(isset($valor2['piso'])){
                                        $registro_unidades[0]->piso= $valor2['piso'];
                                    }
                                    if(isset($valor2['numeroDeDormitorios'])){
                                        $registro_unidades[0]->dormitorio= $valor2['numeroDeDormitorios'];
                                    }
                                    if(isset($valor2['numeroDeBanos'])){
                                        $registro_unidades[0]->bano= $valor2['numeroDeBanos'];
                                    }
                                    if(isset($valor2['orientacion'])){
                                        $registro_unidades[0]->orientacion= $valor2['orientacion'];
                                    }
                                    if(isset($valor2['superficieInterior'])){
                                        $registro_unidades[0]->sup_interio= $valor2['superficieInterior'];
                                    }
                                    
                                    if(isset($valor2['superficieTerraza'])){
                                        $registro_unidades[0]->sup_terraza= $valor2['superficieTerraza'];
                                    }
                                    
                                    if(isset($valor2['superficieJardin'])){
                                        $registro_unidades[0]->sup_jardin= $valor2['superficieJardin'];
                                    }
                                    if(isset($valor2['superficieDespensa'])){//DUDA
                                        $registro_unidades[0]->sup_azotea= $valor2['superficieDespensa'];
                                    }
                                    if(isset($valor2['superficieUtil'])){
                                        $registro_unidades[0]->sup_util= $valor2['superficieUtil'];
                                    }
                                    if(isset($valor2['superficieLogia'])){
                                        $registro_unidades[0]->sup_loggia= $valor2['superficieLogia'];
                                    }

                                    if(isset($valor2['superficieTotal'])){
                                        $registro_unidades[0]->sup_total= $valor2['superficieTotal'];
                                    }
                                    

                                    $registro_unidades[0]->estado_unidad = $estados_api[$valor2['estadoBien']];
                                    $registro_unidades[0]->estado_texto = $nombre_estados_api[$estados_api[$valor2['estadoBien']]];

                                    $registro_unidades[0]->estado_sincro=1;

                                    if(isset($valor2['idNegocio'])){
                                        $registro_unidades[0]->id_negocio= $valor2['idNegocio'];
                                    }
                                    if(isset($valor2['nombreCliente'])){
                                        $registro_unidades[0]->nombre_cliente= $valor2['nombreCliente'];
                                    }
                                    if(isset($valor2['mailCliente'])){
                                        $registro_unidades[0]->mail_cliente= $valor2['mailCliente'];
                                    }
                                    if(isset($valor2['telefonoCliente'])){
                                        $registro_unidades[0]->telefono_cliente= $valor2['telefonoCliente'];
                                    }


                                    //contratos
                                    if((($estados_api[$valor2['estadoBien']]==3)||($estados_api[$valor2['estadoBien']]==4)||($estados_api[$valor2['estadoBien']]==5))&&(isset($valor2['idNegocio']))){

                                        $filtro_24d = array();
                                        $filtro_24d[]= array('numeroDeBien', $valor2['numeroDeBien']);
                                        $filtro_24d[]= array('id_proyecto_dash', $registros[$clave]->id);
                                        $filtro_24d[]= array('idNegocio', $valor2['idNegocio']);
                                        $reg_24d = Descuento24D::where($filtro_24d)->get();
                                        if($reg_24d->count()>0){
                                            // $constante_precio = 0.9;
                                            $constante_precio = 1;
                                            $registro_unidades[0]->vta_financ_24d = 'Si';
                                        }else{
                                            $constante_precio = 1;
                                            $registro_unidades[0]->vta_financ_24d = 'No';
                                        }

                                        $client = new GuzzleHttp\Client();
                                        $response_contrato = $client->request('GET', 'http://'.$urlname.'.mobysuite.com/mobysuite/listContractsPageable',[
                                            'query' => array(
                                                "uName" => $uName,
                                                "uPass" => $uPass,
                                                "contract" => $valor2['idNegocio']
                                            )
                                        ]);
                                        $contratos_mobysuite = json_decode($response_contrato->getBody(), JSON_OBJECT_AS_ARRAY);
                                        
                                        if(isset($contratos_mobysuite['list'][0]['fechaReserva'])){
                                            $registro_unidades[0]->fecha_reserva = date('Y-m-d', strtotime($contratos_mobysuite['list'][0]['fechaReserva']));
                                        }
                                        if(isset($contratos_mobysuite['list'][0]['fechaFirmaPromesa'])){
                                            $registro_unidades[0]->fecha_promesa = date('Y-m-d', strtotime($contratos_mobysuite['list'][0]['fechaFirmaPromesa']));
                                        }else{
                                            if(isset($contratos_mobysuite['list'][0]['fechaPromesa'])){
                                                $registro_unidades[0]->fecha_promesa = date('Y-m-d', strtotime($contratos_mobysuite['list'][0]['fechaPromesa']));
                                            }
                                        }
                                        if(isset($contratos_mobysuite['list'][0]['fechaFirmaEscritura'])){
                                            $registro_unidades[0]->fecha_escritura = date('Y-m-d', strtotime($contratos_mobysuite['list'][0]['fechaFirmaEscritura']));
                                        }

                                        $encontrado=0;
                                        for($i=0;$i<count($contratos_mobysuite['list'][0]['bienes']);$i++){
                                            if((int)$valor2['id'] == (int)$contratos_mobysuite['list'][0]['bienes'][$i]['id']){
                                                $acum_precio_uf = (float) $contratos_mobysuite['list'][0]['bienes'][$i]['valorVenta'] * $constante_precio;
                                                $acum_precio_uf_sin_dscto = (float) $contratos_mobysuite['list'][0]['bienes'][$i]['valorVenta'];
                                                $encontrado=1;
                                            }
                                        }
                                        if($encontrado==0){
                                            $acum_precio_uf = (float) $registro_unidades[0]->precio_minimo_inmobiliaria * $constante_precio;
                                            $acum_precio_uf_sin_dscto = (float) $registro_unidades[0]->precio_minimo_inmobiliaria;
                                        }
                                        /*
                                        if(isset($contratos_mobysuite['list'][0]['precioTotal'])){
                                            $acum_precio_uf = (float) $contratos_mobysuite['list'][0]['precioTotal'];
                                            $acum_precio_uf_sin_dscto = (float) $contratos_mobysuite['list'][0]['precioTotal'];
                                        }else{
                                            $acum_precio_uf = (float) $registro_unidades[0]->precio_minimo_inmobiliaria;
                                            $acum_precio_uf_sin_dscto = (float) $registro_unidades[0]->precio_minimo_inmobiliaria;
                                        }
                                        */
                                    }else{
                                        //$acum_precio_uf = (float) $registro_unidades[0]->precio_minimo_inmobiliaria * $constante_precio;
                                        $acum_precio_uf = (float) $registro_unidades[0]->precio_minimo_inmobiliaria;
                                        $acum_precio_uf_sin_dscto = (float) $registro_unidades[0]->precio_minimo_inmobiliaria;
                                    }

                                    $registro_unidades[0]->precio_uf = $acum_precio_uf;
                                    $registro_unidades[0]->precio_uf_simu = $acum_precio_uf;
                                    $registro_unidades[0]->precio_uf_sin_dscto = $acum_precio_uf_sin_dscto;

                                    // if(isset($valor2['ufMt2'])){
                                    //     $registro_unidades[0]->uf_mt2 = (float) $valor2['ufMt2'];
                                    // }else{
                                        //Municipal
                                        if((float) $registro_unidades[0]->sup_terraza>0){
                                            $municipal_mts = (float) $registro_unidades[0]->sup_util + ((float) $registro_unidades[0]->sup_terraza / 2);
                                        }else{
                                            $municipal_mts = (float) $registro_unidades[0]->sup_util;
                                        }
                                        //UFmt2
                                        if((float) $acum_precio_uf>0 ){
                                            if($municipal_mts>0){
                                                $registro_unidades[0]->uf_mt2 = (float) $acum_precio_uf / (float) $municipal_mts;
                                            }else{
                                                $registro_unidades[0]->uf_mt2 = 0;
                                            }
                                        }else{
                                            $registro_unidades[0]->uf_mt2 = 0;
                                        }
                                    // }

                                    $registro_unidades[0]->fecha_vencimineto_promesa = '0000-00-00';
                                    $registro_unidades[0]->fecha_entrega = '0000-00-00';
                                    

                                    
                                    $jerarquia = array( '1' => '1',
                                                        '2' => '2',
                                                        '3' => '5',
                                                        '4' => '6',
                                                        '5' => '4',
                                                        '6' => '3',
                                                        '7' => '1',
                                                        '8' => '2',
                                                        '9' => '1',
                                                    );

                                    if(($registro_unidades[0]->tipo=='Departamento') && ($registro_unidades[0]->estado_unidad != $estados_api[$valor2['estadoBien']])){
                                        $data_envio = array(
                                            'idfunction'     => 1,
                                            'unidad'         => $registro_unidades[0]->tipo.' '.$valor2['numeroDeBien'],
                                            'proyecto'       => $valor['nombre'],
                                            'estado_ant'     => $registro_unidades[0]->estado_unidad,
                                            'estado_ant_txt' => $registro_unidades[0]->estado_texto,
                                            'estado_sig'     => $estados_api[$valor2['estadoBien']],
                                            'estado_sig_txt' => $valor2['estadoBien'],
                                            'correo_envio'   => array('vwalker@deisa.cl','tsantolaya@deisa.cl')  
                                        );

                                        $url = 'https://datahunter.cl/sistema/lib/modulos/dash_deisa_santolaya/modulo.php';
                                        $header = ['Content-type: application/json'];
                                        $ch = curl_init();
                                        curl_setopt($ch, CURLOPT_URL, $url);
                                        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
                                        curl_setopt($ch, CURLOPT_POST, true);
                                        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_envio));
                                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                        //Execute request
                                        $result_string = curl_exec($ch);
                                        $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

                                        $union_resp = array('resultado'=>json_decode($result_string), 'status'=>$status_code);

                                    }
                                    

                                    $registro_unidades[0]->test_resultado_sincro = '';
                                    $unidad_sincro[] = $registro_unidades[0];
                                    $registro_unidades[0]->save();
                                }

                            }else{
                                
                                $registro_nuevo = new Unidad();

                                $registro_nuevo->id_mobysuite = $valor2['id'];
                                $registro_nuevo->id_proyecto = $valor->id;
                                $registro_nuevo->numeto_depto = $valor2['numeroDeBien'];


                                if(isset($valor2['valorListaOriginal'])){
                                    $registro_nuevo->precio_lista_original= $valor2['valorListaOriginal'];
                                    $registro_nuevo->precio_minimo_inmobiliaria= $valor2['valorListaOriginal'];
                                }
                                if(isset($valor2['valorBase'])){
                                    $registro_nuevo->precio_inmobiliaria= $valor2['valorBase'];
                                }
                                if(isset($valor2['valorLista'])){
                                    $registro_nuevo->precio_lista= $valor2['valorLista'];
                                }
                                
                                if(isset($valor2['tipoBien'])){
                                    $registro_nuevo->tipo = ucfirst(strtolower($valor2['tipoBien']));
                                }
                                if(isset($valor2['tipo'])){
                                    $registro_nuevo->tipologia = $valor2['tipo'];
                                }
                                if(isset($valor2['piso'])){
                                    $registro_nuevo->piso= $valor2['piso'];
                                }
                                if(isset($valor2['numeroDeDormitorios'])){
                                    $registro_nuevo->dormitorio= $valor2['numeroDeDormitorios'];
                                }else{
                                    $registro_nuevo->dormitorio=0;
                                }
                                if(isset($valor2['numeroDeBanos'])){
                                    $registro_nuevo->bano= $valor2['numeroDeBanos'];
                                }else{
                                    $registro_nuevo->bano=0;
                                }
                                if(isset($valor2['orientacion'])){
                                    $registro_nuevo->orientacion= $valor2['orientacion'];
                                }else{
                                    $registro_nuevo->orientacion = '';
                                }
                                if(isset($valor2['superficieInterior'])){
                                    $registro_nuevo->sup_interio= $valor2['superficieInterior'];
                                }else{
                                    $registro_nuevo->sup_interio=0;
                                }
                                if(isset($valor2['superficieTerraza'])){
                                    $registro_nuevo->sup_terraza= $valor2['superficieTerraza'];
                                }else{
                                    $registro_nuevo->sup_terraza=0;
                                }
                                if(isset($valor2['superficieJardin'])){
                                    $registro_nuevo->sup_jardin= $valor2['superficieJardin'];
                                }else{
                                    $registro_nuevo->sup_jardin=0;
                                }
                                if(isset($valor2['superficieDespensa'])){//DUDA
                                    $registro_nuevo->sup_azotea= $valor2['superficieDespensa'];
                                }else{
                                    $registro_nuevo->sup_azotea=0;
                                }
                                if(isset($valor2['superficieUtil'])){
                                    $registro_nuevo->sup_util= $valor2['superficieUtil'];
                                }else{
                                    $registro_nuevo->sup_util=0;
                                }
                                if(isset($valor2['superficieLogia'])){
                                    $registro_nuevo->sup_loggia= $valor2['superficieLogia'];
                                }else{
                                    $registro_nuevo->sup_loggia=0;
                                }
                                if(isset($valor2['superficieTotal'])){
                                    $registro_nuevo->sup_total= $valor2['superficieTotal'];
                                }else{
                                    $registro_nuevo->sup_total=0;
                                }

                                $registro_nuevo->estado_unidad = $estados_api[$valor2['estadoBien']];
                                $registro_nuevo->estado_texto = $nombre_estados_api[$estados_api[$valor2['estadoBien']]];

                                if(isset($valor2['idNegocio'])){
                                    $registro_nuevo->id_negocio= $valor2['idNegocio'];
                                }
                                if(isset($valor2['nombreCliente'])){
                                    $registro_nuevo->nombre_cliente= $valor2['nombreCliente'];
                                }
                                if(isset($valor2['mailCliente'])){
                                    $registro_nuevo->mail_cliente= $valor2['mailCliente'];
                                }
                                if(isset($valor2['telefonoCliente'])){
                                    $registro_nuevo->telefono_cliente= $valor2['telefonoCliente'];
                                }
                                

                                $registro_nuevo->vta_financ_24d = 'No';//no informado

                                //contratos
                                if((($estados_api[$valor2['estadoBien']]==3)||($estados_api[$valor2['estadoBien']]==4)||($estados_api[$valor2['estadoBien']]==5))&&(isset($valor2['idNegocio']))){
                                    $filtro_24d = array();
                                    $filtro_24d[]= array('numeroDeBien', $valor2['numeroDeBien']);
                                    $filtro_24d[]= array('id_proyecto_dash', $registros[$clave]->id);
                                    $filtro_24d[]= array('idNegocio', $valor2['idNegocio']);
                                    $reg_24d = Descuento24D::where($filtro_24d)->get();
                                    if($reg_24d->count()>0){
                                        $constante_precio = 0.9;
                                        $registro_nuevo->vta_financ_24d = 'Si';
                                    }else{
                                        $constante_precio = 1;
                                        $registro_nuevo->vta_financ_24d = 'No';
                                    }
                                    
                                    $client = new GuzzleHttp\Client();
                                    $response_contrato = $client->request('GET', 'http://'.$urlname.'.mobysuite.com/mobysuite/listContractsPageable',[
                                        'query' => array(
                                            "uName" => $uName,
                                            "uPass" => $uPass,
                                            "contract" => $valor2['idNegocio']
                                        )
                                    ]);
                                    $contratos_mobysuite = json_decode($response_contrato->getBody(), JSON_OBJECT_AS_ARRAY);
                                    
                                    if(isset($contratos_mobysuite['list'][0]['fechaReserva'])){
                                        $registro_nuevo->fecha_reserva = date('Y-m-d', strtotime($contratos_mobysuite['list'][0]['fechaReserva']));
                                    }
                                    if(isset($contratos_mobysuite['list'][0]['fechaFirmaPromesa'])){
                                        $registro_nuevo->fecha_promesa = date('Y-m-d', strtotime($contratos_mobysuite['list'][0]['fechaFirmaPromesa']));
                                    }{
                                        if(isset($contratos_mobysuite['list'][0]['fechaPromesa'])){
                                            $registro_nuevo->fecha_promesa = date('Y-m-d', strtotime($contratos_mobysuite['list'][0]['fechaPromesa']));
                                        }
                                    }
                                    
                                    if(isset($contratos_mobysuite['list'][0]['fechaFirmaEscritura'])){
                                        $registro_nuevo->fecha_escritura = date('Y-m-d', strtotime($contratos_mobysuite['list'][0]['fechaFirmaEscritura']));
                                    }

                                    $encontrado=0;
                                    for($i=0;$i<count($contratos_mobysuite['list'][0]['bienes']);$i++){
                                        if($valor2['id']==$contratos_mobysuite['list'][0]['bienes'][$i]['id']){
                                            $acum_precio_uf = (float) $contratos_mobysuite['list'][0]['bienes'][$i]['valorVenta'] * $constante_precio;
                                            $acum_precio_uf_sin_dscto = (float) $contratos_mobysuite['list'][0]['bienes'][$i]['valorVenta'];
                                            $encontrado=1;
                                        }
                                    }
                                    if($encontrado==0){
                                        $acum_precio_uf = (float) $registro_nuevo->precio_minimo_inmobiliaria * $constante_precio;
                                        $acum_precio_uf_sin_dscto = (float) $registro_nuevo->precio_minimo_inmobiliaria;
                                    }
                                    /*
                                    if(isset($contratos_mobysuite['list'][0]['precioTotal'])){
                                        $acum_precio_uf = (float) $contratos_mobysuite['list'][0]['precioTotal'];
                                        $acum_precio_uf_sin_dscto = (float) $contratos_mobysuite['list'][0]['precioTotal'];
                                    }else{
                                        $acum_precio_uf = (float) $registro_nuevo->precio_minimo_inmobiliaria;
                                        $acum_precio_uf_sin_dscto = (float) $registro_nuevo->precio_minimo_inmobiliaria;
                                    }
                                    */
                                }else{
                                    //$acum_precio_uf = (float) $registro_nuevo->precio_minimo_inmobiliaria * $constante_precio;
                                    $acum_precio_uf = (float) $registro_nuevo->precio_minimo_inmobiliaria;
                                    $acum_precio_uf_sin_dscto = (float) $registro_nuevo->precio_minimo_inmobiliaria;
                                }

                                $registro_nuevo->precio_uf = $acum_precio_uf;
                                $registro_nuevo->precio_uf_simu = $acum_precio_uf;
                                $registro_nuevo->precio_uf_sin_dscto = $acum_precio_uf_sin_dscto;

                                if(isset($valor2['ufMt2'])){
                                    $registro_nuevo->uf_mt2 = (float) $valor2['ufMt2'];
                                }else{
                                    //Municipal
                                    if((float) $registro_nuevo->sup_terraza>0){
                                        $municipal_mts = (float) $registro_nuevo->sup_util + ((float) $registro_nuevo->sup_terraza / 2);
                                    }else{
                                        $municipal_mts = (float) $registro_nuevo->sup_util;
                                    }
                                    //UFmt2
                                    if((float) $acum_precio_uf>0 ){
                                        if($municipal_mts>0){
                                            $registro_nuevo->uf_mt2 = (float) $acum_precio_uf / (float) $municipal_mts;
                                        }else{
                                            $registro_nuevo->uf_mt2 = 0;
                                        }
                                    }else{
                                        $registro_nuevo->uf_mt2 = 0;
                                    }
                                }

                                $registro_nuevo->fecha_vencimineto_promesa = '0000-00-00';
                                $registro_nuevo->fecha_entrega = '0000-00-00';


                                $registro_nuevo->estado_nuevo = 1;

                                $registro_nuevo->test_resultado_sincro = '';
                                
                                $registro_nuevo->estado_sincro = 1;
                                $registro_nuevo->estado = 1;

                                $unidad_sincro_nuevo[] = $registro_nuevo;

                                $registro_nuevo->save();
                            }
                            
                        }

                        /**/
                        $registros[$clave]->fecha_ultima_sincro = date("Y-m-d H:i:s");
                        $registros[$clave]->save();
                        
                    }
                }
            }

            //$datos['response'] = $data_array;

            $datos['reason_phrase'] = $response->getReasonPhrase();
            $datos['code'] = $response->getStatusCode();
            $datos['unidades'] =  $unidad_sincro;
            $datos['unidades_nuevas'] =  $unidad_sincro_nuevo;
            $datos['estado'] = 1;

        }else{
            $datos['estado'] = 0;
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function sincroUnidadesLimit(Request $request){

        function formato_fecha($fecha){
            $f = explode('/', $fecha);
            return $f[2].'-'.$f[1].'-'.$f[0];
        }

        $datos = array();
        $error = array();
        $unidad_sincro = array();
        $unidad_sincro_nuevo = array();

        $estados_api = array(
            ''           => 1,      //Disponible
            'Disponible' => 1,      //Disponible
            'Promesado'  => 3,      //Promesado
            'Reservado'  => 5,      //Reserva Firmada
            'Escriturado' => 4,     //Escriturada
        );

        $nombre_estados_api = array(
            1 => 'Disponible',
            2 => 'Pre-Reservado',
            3 => 'Promesado',
            4 => 'Escriturada',
            5 => 'Reserva Firmada',
            6 => 'Reserva Aprobada',
            7 => 'Bloqueado Broker',
            8 => 'Pre-Reservado Broker',
            9 => 'Bloqueado'
        );

        //$client = new GuzzleHttp\Client(['verify' => false]);
        $client = new GuzzleHttp\Client();
        $headers = [
            'Content-Type' => 'application/json',
        ];
        //text/html
        $response = $client->request('GET', 'http://inmobiliarias.sgi.cl/api_biohazard.asp',[$headers]);
        

        //$response = $client->withoutVerifying()->get('http://inmobiliarias.sgi.cl/api_biohazard.asp');
        //$response = Http::withoutVerifying()->get('http://inmobiliarias.sgi.cl/api_biohazard.asp');


        $body = $response->getBody();

        $unidades_limit = json_decode(preg_replace('/[\x00-\x1F\x80-\xFF]/', '',$body->getContents()));


        //$unidades_limit = json_decode($response->getBody()->getContents());  
        //$unidades_limit = json_decode($manuela);                          
        
        
        $i=0;
        
        foreach((array)$unidades_limit->Offers as $clave2 => $valor2){
        
            $valor2 = (array)$valor2;

            $filtro_unidades = array();
            $filtro_unidades[] = array('id_proyecto', 35);
            //$filtro_unidades[] = array('id_api_limit', $valor2['id']);
            $filtro_unidades[] = array('tipo', ucfirst(strtolower($valor2['tipo'])));
            $filtro_unidades[] = array('numeto_depto', $valor2['numero_dpto']);

            $registro_unidades = Unidad::where($filtro_unidades)->get();
            
            if($registro_unidades->count()>0){
                if($registro_unidades[0]->bloqueo_sincro==0){

                    $registro_unidades[0]->id_api_limit= 0;

                    $registro_unidades[0]->tipo = ucfirst(strtolower($valor2['tipo']));
                    $registro_unidades[0]->numeto_depto = $valor2['numero_dpto'];
                    $registro_unidades[0]->tipologia = $valor2['tipologia'];
                    $registro_unidades[0]->piso= $valor2['piso'];
                    $registro_unidades[0]->dormitorio= $valor2['dormitorio'];
                    $registro_unidades[0]->bano= $valor2['bano'];
                    $registro_unidades[0]->orientacion= $valor2['orientacion'];

                    $registro_unidades[0]->precio_uf = round(floatval(str_replace(",", ".", $valor2['precio_venta'])));
                    $registro_unidades[0]->precio_lista_original = round(floatval(str_replace(",", ".", $valor2['precio_lista_original'])));
                    $registro_unidades[0]->precio_inmobiliaria = round(floatval(str_replace(",", ".", $valor2['precio_inmobiliaria'])));
                    $registro_unidades[0]->precio_minimo_inmobiliaria = round(floatval(str_replace(",", ".", $valor2['precio_minimo_inmobiliaria'])));
                    $registro_unidades[0]->precio_lista = round(floatval(str_replace(",", ".", $valor2['precio_lista'])));
                    $registro_unidades[0]->uf_mt2 = round(floatval(str_replace(",", ".", $valor2['uf_mt2'])));

                    $registro_unidades[0]->precio_uf_simu = 0;
                    $registro_unidades[0]->precio_uf_sin_dscto = 0;

                    $registro_unidades[0]->sup_interio = floatval(str_replace(",", ".", $valor2['sup_interio']));
                    $registro_unidades[0]->sup_terraza = floatval(str_replace(",", ".", $valor2['sup_terraza']));
                    $registro_unidades[0]->sup_jardin = floatval(str_replace(",", ".", $valor2['sup_jardin']));
                    $registro_unidades[0]->sup_azotea = floatval(str_replace(",", ".", $valor2['sup_azotea']));
                    $registro_unidades[0]->sup_util = floatval(str_replace(",", ".", $valor2['sup_util']));
                    $registro_unidades[0]->sup_loggia = floatval(str_replace(",", ".", $valor2['sup_loggia']));
                    $registro_unidades[0]->sup_total = floatval(str_replace(",", ".", $valor2['sup_total']));
                    
                    $registro_unidades[0]->estado_unidad = $estados_api[$valor2['estado_texto']];
                    $registro_unidades[0]->estado_texto = $nombre_estados_api[$estados_api[$valor2['estado_texto']]];

                    $registro_unidades[0]->id_negocio= $valor2['oferta_id'];
                    $registro_unidades[0]->nombre_cliente= $valor2['nombre_cliente'];
                    $registro_unidades[0]->mail_cliente= $valor2['mail_cliente'];
                    $registro_unidades[0]->telefono_cliente= $valor2['telefono_cliente'];
                    
                    $registro_unidades[0]->estado_sincro=1;

                    if($valor2['vta_financ_24d']=='S'){
                        $constante_precio = 0.9;
                        $registro_unidades[0]->vta_financ_24d = 'SI';
                    }else{
                        $constante_precio = 1;
                        $registro_unidades[0]->vta_financ_24d = 'NO';
                    }
                    
                    if($valor2['fecha_reserva']!=''){
                        $registro_unidades[0]->fecha_reserva = date('Y-m-d', strtotime(formato_fecha($valor2['fecha_reserva'])));
                    }
                    if($valor2['fecha_promesa']!=''){
                        $registro_unidades[0]->fecha_promesa = date('Y-m-d', strtotime(formato_fecha($valor2['fecha_promesa'])));
                    }
                    if($valor2['fecha_escritura']!=''){
                        $registro_unidades[0]->fecha_escritura = date('Y-m-d', strtotime(formato_fecha($valor2['fecha_escritura'])));
                    }

                    $registro_unidades[0]->fecha_vencimineto_promesa = '0000-00-00';
                    $registro_unidades[0]->fecha_entrega = '0000-00-00';

                    //--------------------------------------

                    $registro_unidades[0]->test_resultado_sincro = '';
                    $unidad_sincro[] = $registro_unidades[0];
                    
                    $registro_unidades[0]->save();
                }

            }else{
                
                $registro_nuevo = new Unidad();

                $registro_nuevo->id_api_limit= 0;
                $registro_nuevo->id_proyecto = 35;
                $registro_nuevo->numeto_depto = $valor2['numero_dpto'];
                $registro_nuevo->tipo = ucfirst(strtolower($valor2['tipo']));
                $registro_nuevo->tipologia = $valor2['tipologia'];
                $registro_nuevo->piso= $valor2['piso'];
                $registro_nuevo->dormitorio= $valor2['dormitorio'];
                $registro_nuevo->bano= $valor2['bano'];
                $registro_nuevo->orientacion= $valor2['orientacion'];

                $registro_nuevo->precio_uf = round(floatval(str_replace(",", ".", $valor2['precio_venta'])));
                $registro_nuevo->precio_lista_original = round(floatval(str_replace(",", ".", $valor2['precio_lista_original'])));
                $registro_nuevo->precio_inmobiliaria = round(floatval(str_replace(",", ".", $valor2['precio_inmobiliaria'])));
                $registro_nuevo->precio_minimo_inmobiliaria = round(floatval(str_replace(",", ".", $valor2['precio_minimo_inmobiliaria'])));
                $registro_nuevo->precio_lista = round(floatval(str_replace(",", ".", $valor2['precio_lista'])));
                $registro_nuevo->uf_mt2 = round(floatval(str_replace(",", ".", $valor2['uf_mt2'])));

                $registro_nuevo->precio_uf_simu = 0;
                $registro_nuevo->precio_uf_sin_dscto = 0;

                $registro_nuevo->sup_interio = floatval(str_replace(",", ".", $valor2['sup_interio']));
                $registro_nuevo->sup_terraza = floatval(str_replace(",", ".", $valor2['sup_terraza']));
                $registro_nuevo->sup_jardin = floatval(str_replace(",", ".", $valor2['sup_jardin']));
                $registro_nuevo->sup_azotea = floatval(str_replace(",", ".", $valor2['sup_azotea']));
                $registro_nuevo->sup_util = floatval(str_replace(",", ".", $valor2['sup_util']));
                $registro_nuevo->sup_loggia = floatval(str_replace(",", ".", $valor2['sup_loggia']));
                $registro_nuevo->sup_total = floatval(str_replace(",", ".", $valor2['sup_total']));
                
                $registro_nuevo->estado_unidad = $estados_api[$valor2['estado_texto']];
                $registro_nuevo->estado_texto = $nombre_estados_api[$estados_api[$valor2['estado_texto']]];

                $registro_nuevo->id_negocio= $valor2['oferta_id'];
                $registro_nuevo->nombre_cliente= $valor2['nombre_cliente'];
                $registro_nuevo->mail_cliente= $valor2['mail_cliente'];
                $registro_nuevo->telefono_cliente= $valor2['telefono_cliente'];
                
                $registro_nuevo->estado_sincro=1;

                if($valor2['vta_financ_24d']=='S'){
                    $constante_precio = 0.9;
                    $registro_nuevo->vta_financ_24d = 'SI';
                }else{
                    $constante_precio = 1;
                    $registro_nuevo->vta_financ_24d = 'NO';
                }
                
                if($valor2['fecha_reserva']!=''){
                    $registro_nuevo->fecha_reserva = date('Y-m-d', strtotime(formato_fecha($valor2['fecha_reserva'])));
                }
                if($valor2['fecha_promesa']!=''){
                    $registro_nuevo->fecha_promesa = date('Y-m-d', strtotime(formato_fecha($valor2['fecha_promesa'])));
                }
                if($valor2['fecha_escritura']!=''){
                    $registro_nuevo->fecha_escritura = date('Y-m-d', strtotime(formato_fecha($valor2['fecha_escritura'])));
                }

                $registro_nuevo->fecha_vencimineto_promesa = '0000-00-00';
                $registro_nuevo->fecha_entrega = '0000-00-00';



                //*********** 


                $registro_nuevo->estado_nuevo = 1;

                $registro_nuevo->test_resultado_sincro = '';
                
                $registro_nuevo->estado_sincro = 1;
                $registro_nuevo->estado = 1;

                $unidad_sincro_nuevo[] = $registro_nuevo;

                $registro_nuevo->save();
            }
            $i++;
        }
        //$datos['prueba2'] = $unidades_limit->Offers;

 
        $filtro_proyectos[]= array('id',35);
        $registros = Proyecto::where($filtro_proyectos)->get();
        foreach($registros as $clave => $valor){
            $registros[$clave]->fecha_ultima_sincro = date("Y-m-d H:i:s");
            $registros[$clave]->save();
        }  
             

        $datos['reason_phrase'] = $response->getReasonPhrase();
        $datos['code'] = $response->getStatusCode();
        $datos['content-type'] = $response->getHeader('content-type')[0];
        $datos['unidades'] =  $unidad_sincro;
        $datos['unidades_nuevas'] =  $unidad_sincro_nuevo;
        $datos['estado'] = 1;
        $datos['cantidad_unidades'] = $i;

        //$datos['prueba'] = $unidades_limit->Offers;

        //var_dump($datos);
        //return $datos;
        return response($datos)->header('Content-Type', 'application/json');
    }

    public function sincroDesestimientosSantolaya(Request $request){

        $client = new GuzzleHttp\Client();
        $response = $client->request('GET', 'https://edicloud.ddns.net/api/desistidos/getdesistidos',[
            'headers' => [
                'Content-Type' => env('API_CONTENT_TYPE'),
                'Authorization'=> env('API_AUTHORIZATION'),
                'x-api-key'=> '87fadf2f384fa50218135148a63d6d74'
            ],
            'query' => array(
                "apiKey" => '87fadf2f384fa50218135148a63d6d74'
            )
        ]);

        $desestimientos = json_decode($response->getBody(), JSON_OBJECT_AS_ARRAY);                        

        foreach($desestimientos as $clave2 => $valor2){
            

            $filtro_proyectos = array();
            $filtro_proyectos[]= array('estado',1);
            $filtro_proyectos[]= array('codigo_mobysuite', $valor2['codProy']);
            $proyecto = Proyecto::where($filtro_proyectos)->get();
            if($proyecto->count()>0){

                $filtro_unidad = array();
                $filtro_unidad[]= array('estado',1);
                $filtro_unidad[]= array('id_proyecto', $proyecto[0]->id);
                $filtro_unidad[]= array('numeto_depto', $valor2['depto']);
                $filtro_unidad[]= array('tipo', 'Departamento');
                $unidad = Unidad::where($filtro_unidad)->get();
                if($unidad->count()>0){

                    $fecha_clean = explode(' ', $valor2['fechaDesistimiento']);
                    $fecha_clean = explode('/', $fecha_clean[0]);
                    $fecha_clean = $fecha_clean[2].'-'.$fecha_clean[1].'-'.$fecha_clean[0].' 00:00:00';

                    

                    $filtro_des = array();
                    $filtro_des[]= array('id_proyecto', $proyecto[0]->id);
                    $filtro_des[]= array('id_unidad_dash', $unidad[0]->id);
                    $filtro_des[]= array('fecha_ingreso', $fecha_clean);
                    $desestimiento = Desestimiento::where($filtro_des)->get();
                    if($desestimiento->count()>0){
                        // $desestimiento[0]->valor = $unidad[0]->$precio_uf;
                        // $desestimiento[0]->save();
                        echo 'Sin Desistimiento';
                    }else{
                        $desestimiento_nuevo = new Desestimiento();
                        $desestimiento_nuevo->id_empresa = $proyecto[0]->id_empresa;
                        $desestimiento_nuevo->id_proyecto = $proyecto[0]->id;
                        $desestimiento_nuevo->id_unidad_dash = $unidad[0]->id;
                        $desestimiento_nuevo->valor = $unidad[0]->precio_uf;
                        $desestimiento_nuevo->fecha_ingreso = $fecha_clean;
                        $desestimiento_nuevo->save();

                        echo $valor2['depto'].' // '.$valor2['codProy'].' // '.$valor2['descProy'];
                        echo '<br>';
                        echo 'fecha: '.$valor2['fechaDesistimiento'];
                        echo '<br>';
                        echo 'fecha clean: '.$fecha_clean;
                        echo '<br>';
                        echo 'proy: '.$proyecto[0]->id;
                        echo '<br>';
                        echo 'unidad: '.$unidad[0]->id;
                        echo '<br>------<br>';
                    }
                }
            }
        }
    }
    public function sincroDesestimientosDeisa(Request $request){

        $client = new GuzzleHttp\Client();
        $response = $client->request('GET', 'https://edicloud.ddns.net/api/desistidos/getdesistidos',[
            'headers' => [
                'Content-Type' => env('API_CONTENT_TYPE'),
                'Authorization'=> env('API_AUTHORIZATION'),
                'x-api-key'=> '8dc34822cfe8d0deb7b266a0336c7a35'
            ],
            'query' => array(
                "apiKey" => '8dc34822cfe8d0deb7b266a0336c7a35'
            )
        ]);

        $desestimientos = json_decode($response->getBody(), JSON_OBJECT_AS_ARRAY);                        

        foreach($desestimientos as $clave2 => $valor2){
            

            $filtro_proyectos = array();
            $filtro_proyectos[]= array('estado',1);
            $filtro_proyectos[]= array('codigo_mobysuite', $valor2['codProy']);
            $proyecto = Proyecto::where($filtro_proyectos)->get();
            if($proyecto->count()>0){

                $filtro_unidad = array();
                $filtro_unidad[]= array('estado',1);
                $filtro_unidad[]= array('id_proyecto', $proyecto[0]->id);
                $filtro_unidad[]= array('numeto_depto', $valor2['depto']);
                $filtro_unidad[]= array('tipo', 'Departamento');
                $unidad = Unidad::where($filtro_unidad)->get();
                if($unidad->count()>0){

                    $fecha_clean = explode(' ', $valor2['fechaDesistimiento']);
                    $fecha_clean = explode('/', $fecha_clean[0]);
                    $fecha_clean = $fecha_clean[2].'-'.$fecha_clean[1].'-'.$fecha_clean[0].' 00:00:00';

                    

                    $filtro_des = array();
                    $filtro_des[]= array('id_proyecto', $proyecto[0]->id);
                    $filtro_des[]= array('id_unidad_dash', $unidad[0]->id);
                    $filtro_des[]= array('fecha_ingreso', $fecha_clean);
                    $desestimiento = Desestimiento::where($filtro_des)->get();
                    if($desestimiento->count()>0){
                        // $desestimiento[0]->valor = $unidad[0]->$precio_uf;
                        // $desestimiento[0]->save();
                        echo 'Sin Desistimiento';
                    }else{
                        $desestimiento_nuevo = new Desestimiento();
                        $desestimiento_nuevo->id_empresa = $proyecto[0]->id_empresa;
                        $desestimiento_nuevo->id_proyecto = $proyecto[0]->id;
                        $desestimiento_nuevo->id_unidad_dash = $unidad[0]->id;
                        $desestimiento_nuevo->valor = $unidad[0]->precio_uf;
                        $desestimiento_nuevo->fecha_ingreso = $fecha_clean;
                        $desestimiento_nuevo->save();

                        echo $valor2['depto'].' // '.$valor2['codProy'].' // '.$valor2['descProy'];
                        echo '<br>';
                        echo 'fecha: '.$valor2['fechaDesistimiento'];
                        echo '<br>';
                        echo 'fecha clean: '.$fecha_clean;
                        echo '<br>';
                        echo 'proy: '.$proyecto[0]->id;
                        echo '<br>';
                        echo 'unidad: '.$unidad[0]->id;
                        echo '<br>------<br>';
                    }
                }
            }
        }
    }
    public function sincro24dSantolaya(Request $request){

        $client = new GuzzleHttp\Client();
        $response = $client->request('GET', 'https://edicloud.ddns.net/api/planes/getplanes',[
            'headers' => [
                'Content-Type' => env('API_CONTENT_TYPE'),
                'Authorization'=> env('API_AUTHORIZATION'),
                'x-api-key'=> '87fadf2f384fa50218135148a63d6d74'
            ],
            'query' => array(
                "apiKey" => '87fadf2f384fa50218135148a63d6d74'
            )
        ]);
        $reg_24d = json_decode($response->getBody(), JSON_OBJECT_AS_ARRAY);                        

        foreach($reg_24d as $clave2 => $valor2){
            if($valor2['tipoFinanciamiento']=='Pago Contra Escritura 24D'){
                
                $filtro_proyectos = array();
                $filtro_proyectos[]= array('estado',1);
                $filtro_proyectos[]= array('codigo_mobysuite', $valor2['codProy']);
                $proyecto = Proyecto::where($filtro_proyectos)->get();
                if($proyecto->count()>0){
    
                    $uName = $proyecto[0]->name_api_mobysuite;
                    $uPass = $proyecto[0]->pass_api_mobysuite;
                    $urlname = $proyecto[0]->urlname_api_mobysuite;
                    $id_proyecto_dash = $proyecto[0]->id;

                    if(!empty($uName) && !empty($uPass) && !empty($urlname)){
                    
                        try {
                            $client2 = new GuzzleHttp\Client();
                            $response_contrato = $client2->request('GET', 'http://'.$urlname.'.mobysuite.com/mobysuite/listContractsPageable',[
                                'query' => array(
                                    "uName" => $uName,
                                    "uPass" => $uPass,
                                    "contract" => $valor2['idNegocio']
                                )
                            ]);
                        } catch (\GuzzleHttp\Exception\RequestException $e) {
                            $response_contrato = $e->getResponse();
                        }
                        $contratos_mobysuite = json_decode($response_contrato->getBody(), JSON_OBJECT_AS_ARRAY);
                        

                        if(isset($contratos_mobysuite['messageType'])){

                        }else{
                            echo 'codProy: '.$valor2['codProy'];
                            echo '<br>';
                            echo 'descProy: '.$valor2['descProy'];
                            echo '<br>';
                            echo 'idNegocio: '.$valor2['idNegocio'];
                            echo '<br>';
                            echo 'tipoFinanciamiento: '.$valor2['tipoFinanciamiento'];
                            echo '<br>';

                            echo '$uName: '.$uName;
                            echo '<br>';
                            echo '$uPass: '.$uPass;
                            echo '<br>';
                            echo '$urlname: '.$urlname;
                            echo '<br><br>';
                            echo 'Proyecto: '.$contratos_mobysuite['list'][0]['proyecto']['nombreProyecto'];
                            echo '<br>';
                            echo 'Cant: '.count($contratos_mobysuite['list'][0]['bienes']);
                            echo '<br>';
                            echo '<br>';
                            for($i=0;$i<count($contratos_mobysuite['list'][0]['bienes']);$i++){
                                echo 'tipoBien: '.$contratos_mobysuite['list'][0]['bienes'][$i]['tipoBien'];
                                echo '<br>';
                                echo 'numeroDeBien: '.$contratos_mobysuite['list'][0]['bienes'][$i]['numeroDeBien'];
                                echo '<br>';



                                $filtro_24d = array();
                                $filtro_24d[]= array('idNegocio', $valor2['idNegocio']);
                                $filtro_24d[]= array('tipoFinanciamiento', $valor2['tipoFinanciamiento']);
                                $reg_24d = Descuento24D::where($filtro_24d)->get();
                                if($reg_24d->count()>0){
                                    // $desestimiento[0]->valor = $unidad[0]->$precio_uf;
                                    // $desestimiento[0]->save();
                                    echo 'sincronizado 24d';
                                    echo '<br>';
                                    echo '<br>';
                                }else{
                                    $Descuento24D_nuevo = new Descuento24D();
                                    $Descuento24D_nuevo->id_proyecto_dash = $id_proyecto_dash;
                                    $Descuento24D_nuevo->codProy = $valor2['codProy'];
                                    $Descuento24D_nuevo->descProy = $valor2['descProy'];
                                    $Descuento24D_nuevo->idNegocio = $valor2['idNegocio'];
                                    $Descuento24D_nuevo->tipoFinanciamiento = $valor2['tipoFinanciamiento'];
                                    $Descuento24D_nuevo->aplicaPlan = $valor2['aplicaPlan'];
                                    $Descuento24D_nuevo->montoPactado = $valor2['montoPactado'];
                                    $Descuento24D_nuevo->tipoBien = $contratos_mobysuite['list'][0]['bienes'][$i]['tipoBien'];
                                    $Descuento24D_nuevo->numeroDeBien = $contratos_mobysuite['list'][0]['bienes'][$i]['numeroDeBien'];
                                    $Descuento24D_nuevo->save();
            
                                    echo 'STATUS: ingresado';
                                    echo '<br>';
                                    echo '<br>';
                                }

                            }    

                            echo '-------------------------<br>';
                        }
                    }
                }
            }
        }
    }
    public function sincro24dDeisa(Request $request){

        $client = new GuzzleHttp\Client();
        $response = $client->request('GET', 'https://edicloud.ddns.net/api/planes/getplanes',[
            'headers' => [
                'Content-Type' => env('API_CONTENT_TYPE'),
                'Authorization'=> env('API_AUTHORIZATION'),
                'x-api-key'=> '8dc34822cfe8d0deb7b266a0336c7a35'
            ],
            'query' => array(
                "apiKey" => '8dc34822cfe8d0deb7b266a0336c7a35'
            )
        ]);
        $reg_24d = json_decode($response->getBody(), JSON_OBJECT_AS_ARRAY);                        

        foreach($reg_24d as $clave2 => $valor2){
            if($valor2['tipoFinanciamiento']=='Pago Contra Escritura 24D'){
                
                $filtro_proyectos = array();
                $filtro_proyectos[]= array('estado',1);
                $filtro_proyectos[]= array('codigo_mobysuite', $valor2['codProy']);
                $proyecto = Proyecto::where($filtro_proyectos)->get();
                if($proyecto->count()>0){
    
                    $uName = $proyecto[0]->name_api_mobysuite;
                    $uPass = $proyecto[0]->pass_api_mobysuite;
                    $urlname = $proyecto[0]->urlname_api_mobysuite;
                    $id_proyecto_dash = $proyecto[0]->id;

                    if(!empty($uName) && !empty($uPass) && !empty($urlname)){
                    
                        try {
                            $client2 = new GuzzleHttp\Client();
                            $response_contrato = $client2->request('GET', 'http://'.$urlname.'.mobysuite.com/mobysuite/listContractsPageable',[
                                'query' => array(
                                    "uName" => $uName,
                                    "uPass" => $uPass,
                                    "contract" => $valor2['idNegocio']
                                )
                            ]);
                        } catch (\GuzzleHttp\Exception\RequestException $e) {
                            $response_contrato = $e->getResponse();
                        }
                        $contratos_mobysuite = json_decode($response_contrato->getBody(), JSON_OBJECT_AS_ARRAY);
                        

                        if(isset($contratos_mobysuite['messageType'])){

                        }else{
                            echo 'codProy: '.$valor2['codProy'];
                            echo '<br>';
                            echo 'descProy: '.$valor2['descProy'];
                            echo '<br>';
                            echo 'idNegocio: '.$valor2['idNegocio'];
                            echo '<br>';
                            echo 'tipoFinanciamiento: '.$valor2['tipoFinanciamiento'];
                            echo '<br>';

                            echo '$uName: '.$uName;
                            echo '<br>';
                            echo '$uPass: '.$uPass;
                            echo '<br>';
                            echo '$urlname: '.$urlname;
                            echo '<br><br>';
                            echo 'Proyecto: '.$contratos_mobysuite['list'][0]['proyecto']['nombreProyecto'];
                            echo '<br>';
                            echo 'Cant: '.count($contratos_mobysuite['list'][0]['bienes']);
                            echo '<br>';
                            echo '<br>';
                            for($i=0;$i<count($contratos_mobysuite['list'][0]['bienes']);$i++){
                                echo 'tipoBien: '.$contratos_mobysuite['list'][0]['bienes'][$i]['tipoBien'];
                                echo '<br>';
                                echo 'numeroDeBien: '.$contratos_mobysuite['list'][0]['bienes'][$i]['numeroDeBien'];
                                echo '<br>';



                                $filtro_24d = array();
                                $filtro_24d[]= array('idNegocio', $valor2['idNegocio']);
                                $filtro_24d[]= array('tipoFinanciamiento', $valor2['tipoFinanciamiento']);
                                $reg_24d = Descuento24D::where($filtro_24d)->get();
                                if($reg_24d->count()>0){
                                    // $desestimiento[0]->valor = $unidad[0]->$precio_uf;
                                    // $desestimiento[0]->save();
                                    echo 'sincronizado 24d';
                                    echo '<br>';
                                    echo '<br>';
                                }else{
                                    $Descuento24D_nuevo = new Descuento24D();
                                    $Descuento24D_nuevo->id_proyecto_dash = $id_proyecto_dash;
                                    $Descuento24D_nuevo->codProy = $valor2['codProy'];
                                    $Descuento24D_nuevo->descProy = $valor2['descProy'];
                                    $Descuento24D_nuevo->idNegocio = $valor2['idNegocio'];
                                    $Descuento24D_nuevo->tipoFinanciamiento = $valor2['tipoFinanciamiento'];
                                    $Descuento24D_nuevo->aplicaPlan = $valor2['aplicaPlan'];
                                    $Descuento24D_nuevo->montoPactado = $valor2['montoPactado'];
                                    $Descuento24D_nuevo->tipoBien = $contratos_mobysuite['list'][0]['bienes'][$i]['tipoBien'];
                                    $Descuento24D_nuevo->numeroDeBien = $contratos_mobysuite['list'][0]['bienes'][$i]['numeroDeBien'];
                                    $Descuento24D_nuevo->save();
            
                                    echo 'STATUS: ingresado';
                                    echo '<br>';
                                    echo '<br>';
                                }

                            }    

                            echo '-------------------------<br>';
                        }
                    }
                }
            }
        }
    }

}
