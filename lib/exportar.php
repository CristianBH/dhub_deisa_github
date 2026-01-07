<?php
include('class/config.php');
include('class/db.php');

extract($_REQUEST);

switch($_REQUEST['excel']){
    case 'unidad':
        $html='<table border="1">
                <tr>
                    <th>ID</th>
                    <th>Tipo</th>
                    <th>Numero</th>
                    <th>Tipologia</th>
                    <th>Precio Venta</th>
                    <th>Precio Lista Original</th>
                    <th>Precio Minimo Inmobiliaria</th>
                    <th>Precio Inmobiliaria</th>
                    <th>Precio Lista</th>
                    <th>24D</th>
                    <th>UF mt<sup>2</sup></th>
                    <th>Estado</th>
                    <th>Piso</th>
                    <th>Dorm</th>
                    <th>Baño</th>
                    <th>Orientacion</th>
                    <th>Sup. Interior</th>
                    <th>Sup. Terraza</th>
                    <th>Sup. Jardin</th>
                    <th>Sup. Azotea</th>
                    <th>Sup. Util</th>
                    <th>Sup. Loggia</th>
                    <th>Sup. Total</th>
                    <th>Fecha Reserva</th>
                    <th>Fecha Promesa</th>
                    <th>Fecha Escritura</th>
                </tr>';
        if(($estados=='0')||($estados=='')){
            $filtro = '';
        }else{
            $filtro = ' AND estado='.$estados;
        }

        $bd = new db();
        $columnas = array("id",
                            "tipo",
                            "numeto_depto",
                            "tipologia",
                            "precio_uf",
                            "precio_lista_original",
                            "precio_minimo_inmobiliaria",
                            "precio_inmobiliaria",
                            "precio_lista",
                            "vta_financ_24d",
                            "uf_mt2",
                            "estado_texto",
                            "piso",
                            "dormitorio",
                            "bano",
                            "orientacion",
                            "sup_interio",
                            "sup_terraza",
                            "sup_jardin",
                            "sup_azotea",
                            "sup_util",
                            "sup_loggia",
                            "sup_total",
                            "fecha_reserva",
                            "fecha_promesa",
                            "fecha_escritura");

        


        $bd->setColumnas($columnas);
        $bd->setTabla('unidad');
        $bd->setFiltro('id_proyecto='.$id_proyecto.$filtro);
        $bd->setOrden('id DESC');
        $bd->select();
        $bd->ejecutar();

        while($row = $bd->resultado()){
            $html.='<tr>
                        <td>'.utf8_encode($row['id']).'</td>
                        <td>'.utf8_encode($row['tipo']).'</td>
                        <td>'.utf8_encode($row['numeto_depto']).'</td>
                        <td>'.utf8_encode($row['tipologia']).'</td>
                        <td>'.utf8_encode($row['precio_uf']).'</td>
                        <td>'.utf8_encode($row['precio_lista_original']).'</td>
                        <td>'.utf8_encode($row['precio_minimo_inmobiliaria']).'</td>
                        <td>'.utf8_encode($row['precio_inmobiliaria']).'</td>
                        <td>'.utf8_encode($row['precio_lista']).'</td>
                        <td>'.utf8_encode($row['vta_financ_24d']).'</td>
                        <td>'.utf8_encode($row['uf_mt2']).'</td>
                        <td>'.utf8_encode($row['estado_texto']).'</td>
                        <td>'.utf8_encode($row['piso']).'</td>
                        <td>'.utf8_encode($row['dormitorio']).'</td>
                        <td>'.utf8_encode($row['bano']).'</td>
                        <td>'.utf8_encode($row['orientacion']).'</td>
                        <td>'.utf8_encode($row['sup_interio']).'</td>
                        <td>'.utf8_encode($row['sup_terraza']).'</td>
                        <td>'.utf8_encode($row['sup_jardin']).'</td>
                        <td>'.utf8_encode($row['sup_azotea']).'</td>
                        <td>'.utf8_encode($row['sup_util']).'</td>
                        <td>'.utf8_encode($row['sup_loggia']).'</td>
                        <td>'.utf8_encode($row['sup_total']).'</td>
                        <td>'.utf8_encode($row['fecha_reserva']).'</td>
                        <td>'.utf8_encode($row['fecha_promesa']).'</td>
                        <td>'.utf8_encode($row['fecha_escritura']).'</td>
                    </tr>';
        }	
        $html.='</table>';

        header('Content-type: application/vnd.ms-excel');
		header("Content-Disposition: attachment; filename=unidades.xls");
		header("Pragma: no-cache");
		header("Expires: 0");
		
		echo utf8_decode($html);
    break;

    case 'reservas':
        
        $bd  = new db(); 
        $bd2 = new db(); 
        $bd3 = new db(); 
        $bd4 = new db(); 
        $bd5 = new db(); 
        
        $columnas = array( "id_reserva", 
                            "id_usuario",
                            "nombre_reserva", 
                            "apellido_reserva", 
                            "email_reserva", 
                            "telefono_reserva", 
                            "rut_reserva", 
                            "id_proyecto", 
                            "nombre_proyecto", 
                            "cuotas_pie", 
                            "porcentaje_pie_reserva", 
                            "cuotas_reserva", 
                            "uf_reserva", 
                            "nacionalidad_reserva", 
                            "profesion_reserva", 
                            "estadocivil_reserva", 
                            "domicilio_reserva", 
                            "regmatrimonial_reserva", 
                            "nombreconyuge_reserva", 
                            "rutconyuge_reserva", 
                            "telefonocasa_reserva", 
                            "telefonooficina_reserva", 
                            "telefonocelular_reserva", 
                            "tipocompra_reserva", 
                            "banco_reserva", 
                            "politicamente_reserva", 
                            "estado",
                            "estado_preaprobado", 
                            "fecha_registro");

        $bd->setColumnas($columnas);
        $bd->setTabla('reserva');
        if($id_proyecto!=''){
            $bd->setFiltro('id_proyecto='.$id_proyecto);
        }else{
            $bd->setFiltro('1');
        }
        $bd->setOrden('id_reserva DESC');
        $bd->select();
        $bd->ejecutar();
        $datos = array();
        while($row = $bd->resultado()){
            
            $columnas2 = array("id_reserva_documento", "nombre_reserva_documento", "documento_reserva_documento");
            $bd2->setColumnas($columnas2);
            $bd2->setTabla('reserva_documento');
            $bd2->setFiltro('id_reserva='.$row['id_reserva']);
            $bd2->setOrden('id_reserva DESC');
            $bd2->select();
            $bd2->ejecutar();
            $documentos = array();
            while($row2 = $bd2->resultado()){
                $documentos[]=array('id'=>$row2['id_reserva_documento'], 
                                'nombre'=>utf8_encode($row2['nombre_reserva_documento']),
                                'url'=>'https://deisa.dhub.cl/documentos/'.utf8_encode($row2['documento_reserva_documento'])
                            );
            }

            $columnas5 = array("nombre", "apellido_paterno", "apellido_materno");
            $bd5->setColumnas($columnas5);
            $bd5->setTabla('usuario');
            $bd5->setFiltro('id_usuario='.$row['id_usuario']);
            $bd5->setOrden('id_usuario DESC');
            $bd5->select();
            $bd5->ejecutar();
            $row5 = $bd5->resultado();

            $columnas4 = array( 'id_detalle_reserva',
                                'id_unidad',
                                'nombre_unidad',
                                'precio_detalle_reserva',
                                'descuento_detalle_reserva',
                                'tipo_unidad');
            $bd4->setColumnas($columnas4);
            $bd4->setTabla('detalle_reserva');
            $bd4->setFiltro('id_reserva='.$row['id_reserva']);
            $bd4->setOrden('precio_detalle_reserva DESC');
            $bd4->select();
            $bd4->ejecutar();
            $detalle = array();
            while($row4 = $bd4->resultado()){
                $detalle[]=array(
                            "id_detalle_reserva"        => utf8_encode($row4['id_detalle_reserva']),
                            "id_unidad"                 => utf8_encode($row4['id_unidad']),
                            "nombre_unidad"             => utf8_encode($row4['nombre_unidad']),
                            "precio_unidad"             => utf8_encode($row4['precio_detalle_reserva']),
                            "descuento_unidad"          => utf8_encode($row4['descuento_detalle_reserva']),
                            "nombre_categoria_unidad"   => utf8_encode($row4['tipo_unidad'])
                        );
            }

            $columnas3 = array( 'reserva_promocion.id_promocion',
                                'reserva_promocion.nombre_promocion',
                                'reserva_promocion.porcentaje_dscto_promocion',
                                'promocion.modo_dscto_promocion');
            $bd3->setColumnas($columnas3);
            $bd3->setTabla('reserva_promocion INNER JOIN promocion ON reserva_promocion.id_promocion=promocion.id_promocion');
            $bd3->setFiltro('id_reserva='.$row['id_reserva']);
            $bd3->setOrden('porcentaje_dscto_promocion DESC');
            $bd3->select();
            $bd3->ejecutar();
            $promos = array();
            $total_costo_promo = 0;
            while($row3 = $bd3->resultado()){
                $promos[]=array(
                            "id_promocion"               => utf8_encode($row3['id_promocion']),
                            "nombre_promocion"           => utf8_encode($row3['nombre_promocion']),
                            "modo_dscto_promocion"       => utf8_encode($row3['modo_dscto_promocion']),
                            "porcentaje_dscto_promocion" => utf8_encode($row3['porcentaje_dscto_promocion'])
                        );
                $total_costo_promo+=$row3['porcentaje_dscto_promocion'];        
            }

            


            array_push($datos,array(
                "id_reserva"		        => utf8_encode($row['id_reserva']),
                "nombre_usuario"            => utf8_encode($row5['nombre'].' '.$row5['apellido_paterno'].' '.$row5['apellido_materno']),
                "nombre_reserva"		    => utf8_encode($row['nombre_reserva']),
                "apellido_reserva"		    => utf8_encode($row['apellido_reserva']),
                "email_reserva"		        => utf8_encode($row['email_reserva']),
                "telefono_reserva"		    => utf8_encode($row['telefono_reserva']),
                "rut_reserva"		        => utf8_encode($row['rut_reserva']),
                "id_proyecto"		        => utf8_encode($row['id_proyecto']),
                "nombre_proyecto"		    => utf8_encode($row['nombre_proyecto']),
                "cuotas_pie"		        => utf8_encode($row['cuotas_pie']),
                "porcentaje_pie_reserva"	=> utf8_encode($row['porcentaje_pie_reserva']),
                "cuotas_reserva"		    => utf8_encode($row['cuotas_reserva']),
                "uf_reserva"		        => utf8_encode($row['uf_reserva']),
                "nacionalidad_reserva"		=> utf8_encode($row['nacionalidad_reserva']),
                "profesion_reserva"		    => utf8_encode($row['profesion_reserva']),
                "estadocivil_reserva"		=> utf8_encode($row['estadocivil_reserva']),
                "domicilio_reserva"		    => utf8_encode($row['domicilio_reserva']),
                "regmatrimonial_reserva"	=> utf8_encode($row['regmatrimonial_reserva']),
                "nombreconyuge_reserva"		=> utf8_encode($row['nombreconyuge_reserva']),
                "rutconyuge_reserva"		=> utf8_encode($row['rutconyuge_reserva']),
                "telefonocasa_reserva"		=> utf8_encode($row['telefonocasa_reserva']),
                "telefonooficina_reserva"	=> utf8_encode($row['telefonooficina_reserva']),
                "telefonocelular_reserva"	=> utf8_encode($row['telefonocelular_reserva']),
                "tipocompra_reserva"		=> utf8_encode($row['tipocompra_reserva']),
                "banco_reserva"		        => utf8_encode($row['banco_reserva']),
                "politicamente_reserva"		=> utf8_encode($row['politicamente_reserva']),
                "documentos"		        => $documentos,
                "detalle"		            => $detalle,
                "promociones"	            => $promos,
                "total_costo_promo"         => $total_costo_promo,
                "estado"		            => utf8_encode($row['estado']),
                "estado_preaprobado"        => utf8_encode($row['estado_preaprobado']),
                "fecha_registro"		    => date_format(date_create($row['fecha_registro']), 'd/m/Y H:i:s')
            ));
            
        }
        
        
        // Determinar el máximo número de unidades en las reservas
        $max_unidades = 0;
        foreach($datos as $reserva){
            $num_unidades = count($reserva['detalle']);
            if($num_unidades > $max_unidades){
                $max_unidades = $num_unidades;
            }
        }

        // Recopilar todas las promociones únicas
        $all_promotions = array();
        foreach($datos as $reserva){
            foreach($reserva['promociones'] as $promo){
                $id = $promo['id_promocion'];
                if(!isset($all_promotions[$id])){
                    $all_promotions[$id] = $promo['nombre_promocion'];
                }
            }
        }
        ksort($all_promotions); // Ordenar por ID de promoción

        $html='<table border="1">
                    <tr>
                        <th>ID Reserva</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>RUT</th>
                        <th>ID Proyecto</th>
                        <th>Proyecto</th>
                        <th>Nombre Broker</th>
                        <th>Nacionalidad</th>
                        <th>Profesión</th>
                        <th>Estado Civil</th>
                        <th>Domicilio</th>
                        <th>Reg. Matrimonial</th>
                        <th>Nombre Cónyuge</th>
                        <th>Rut Cónyuge</th>
                        <th>Teléfono Casa</th>
                        <th>Teléfono Oficina</th>
                        <th>Teléfono Celular</th>
                        <th>Tipo de Compra</th>
                        <th>Banco</th>
                        <th>Persona Expuesta Políticamente</th>
                        <th>Fecha Reserva</th>
                        <th>Estado Pre-aprobado</th>
                        <th>Estado aprobado</th>';
        foreach($all_promotions as $id => $name){
            $html .= '<th>'.$name.'</th>';
        }
        $html .= '<th>Total Promociones UF</th>';
        for($u=1; $u<=$max_unidades; $u++){
            $html .= '<th>Detalle Unidad '.$u.'</th>';
        }
        $html .= '<th>Documentos</th>
                    </tr>';
        for($i=0;$i<count($datos);$i++){

            $html_docs='<ol>';
            for($j=0;$j<count($datos[$i]['documentos']);$j++){
                $html_docs.='<li><a href="'.$datos[$i]['documentos'][$j]['url'].'">'.$datos[$i]['documentos'][$j]['nombre'].'</a></li>';
            }
            $html_docs.='</ol>';

            $detalles_unidades = array();
            for($x=0;$x<count($datos[$i]['detalle']);$x++){
                $detalles_unidades[] = $datos[$i]['detalle'][$x]['nombre_categoria_unidad'].' '.$datos[$i]['detalle'][$x]['nombre_unidad'];
            }

            // No need for promociones_datos anymore

            if($datos[$i]['estado']==1){
                $est_pre_aprobado='SI';
            }else{
                $est_pre_aprobado='NO';
            }
            if($datos[$i]['estado_preaprobado']==1){
                $est_aprobado='SI';
            }else{
                $est_aprobado='NO';
            }

            $html.='<tr>
                        <td>'.$datos[$i]['id_reserva'].'</td>
                        <td>'.$datos[$i]['nombre_reserva'].'</td>
                        <td>'.$datos[$i]['apellido_reserva'].'</td>
                        <td>'.$datos[$i]['email_reserva'].'</td>
                        <td>'.$datos[$i]['telefono_reserva'].'</td>
                        <td>'.$datos[$i]['rut_reserva'].'</td>
                        <td>'.$datos[$i]['id_proyecto'].'</td>
                        <td>'.$datos[$i]['nombre_proyecto'].'</td>
                        <td>'.$datos[$i]['nombre_usuario'].'</td>
                        <td>'.$datos[$i]['nacionalidad_reserva'].'</td>
                        <td>'.$datos[$i]['profesion_reserva'].'</td>
                        <td>'.$datos[$i]['estadocivil_reserva'].'</td>
                        <td>'.$datos[$i]['domicilio_reserva'].'</td>
                        <td>'.$datos[$i]['regmatrimonial_reserva'].'</td>
                        <td>'.$datos[$i]['nombreconyuge_reserva'].'</td>
                        <td>'.$datos[$i]['rutconyuge_reserva'].'</td>
                        <td>'.$datos[$i]['telefonocasa_reserva'].'</td>
                        <td>'.$datos[$i]['telefonooficina_reserva'].'</td>
                        <td>'.$datos[$i]['telefonocelular_reserva'].'</td>
                        <td>'.$datos[$i]['tipocompra_reserva'].'</td>
                        <td>'.$datos[$i]['banco_reserva'].'</td>
                        <td>'.$datos[$i]['politicamente_reserva'].'</td>
                        <td>'.$datos[$i]['fecha_registro'].'</td>
                        <td>'.$est_pre_aprobado.'</td>
                        <td>'.$est_aprobado.'</td>';
            foreach($all_promotions as $id => $name){
                $costo = '';
                foreach($datos[$i]['promociones'] as $promo){
                    if($promo['id_promocion'] == $id){
                        $costo = $promo['porcentaje_dscto_promocion'] . ' ' . $promo['modo_dscto_promocion'];
                        break;
                    }
                }
                $html .= '<td>'.$costo.'</td>';
            }
            // Calcular total promociones UF
            $total_promo_uf = 0;
            foreach($datos[$i]['promociones'] as $promo){
                $modo = $promo['modo_dscto_promocion'];
                $porcentaje = $promo['porcentaje_dscto_promocion'];
                if($modo == '%'){
                    $sum_base = 0;
                    foreach($datos[$i]['detalle'] as $det){
                        if(($det['nombre_categoria_unidad']=='Departamento')||($det['nombre_categoria_unidad']=='Local')){
                            $precio = $det['precio_unidad'];
                            $descuento = $det['descuento_unidad'];
                            $sum_base += ($precio - $descuento);
                        }
                    }
                    $cost = $sum_base * ($porcentaje / 100);
                } else {
                    $cost = $porcentaje;
                }
                $total_promo_uf += $cost;
            }
            $html .= '<td>'.number_format($total_promo_uf, 2, ',', '.').'</td>';
            for($u=0; $u<$max_unidades; $u++){
                $html .= '<td>'.(isset($detalles_unidades[$u]) ? $detalles_unidades[$u] : '').'</td>';
            }
            $html .= '<td>'.$html_docs.'</td>
                    </tr>';
        }	
        $html.='</table>';	
        

        header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=Reservas.xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo utf8_decode($html);
    break;
}
?>