<?php extract($_REQUEST);?>
<?php include('header.php');?>
<link rel="stylesheet" href="assets/cdn/datatables/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="assets/cdn/datatables/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="assets/cdn/datatables/buttons.dataTables.min.css" />
<link rel="stylesheet" href="css/plugins.bundle.css" type="text/css" />

<div id="modal-asignacion" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Nueva asignación</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Tipo de usuario</label>
                <select id="sel_tipo_usuario" class="form-select mb-3" onclick="get_usuarios()"></select>

                <label class="form-label">Usuario</label>
                <select id="sel_broker" class="form-select"></select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="reasignar()" class="btn btn-success waves-effect">Aceptar</button>
                <!-- <input type="hidden" name="" id="id_eliminar"> -->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div id="modal-rechazo" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Rechazo reserva</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
				<form class="form-horizontal">
					<div class="form-group">
						<label class="col-md-12">Comentario</label>
						<div class="col-md-12">
							<textarea id="comentario" class="form-control" rows="5"></textarea>
						</div>
					</div>
				</form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="rechazar_reserva()" class="btn btn-success waves-effect">Aceptar</button>
            </div>
        </div>
    </div>
</div>
<div id="modal-confirm" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Eliminar</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Desea eliminar el registro?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="btn_eliminar_res" class="btn btn-success waves-effect">Aceptar</button>
                <input type="hidden" name="" id="id_eliminar">
                <input type="hidden" name="" id="id_eliminar_mobysuite">
            </div>
        </div>
    </div>
</div>
<div id="modal-confirm-estado" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Estado reserva</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <select id="estado_reserva_cambio" class="form-control mb-3">
					<option value="0">Pre-Reservado Broker</option>
					<option value="1">Reserva Aprobada</option>
					<option value="3">Promesado</option>
				</select>

				<input type="date" class="form-control" id="fecha_promesa_estado" style="display:none;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="cambiar_estado_opened()" class="btn btn-success waves-effect">Aceptar</button>
            </div>
        </div>
    </div>
</div>
<div id="modal-anular" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Anular</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Desea anular la reserva?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="anular()" class="btn btn-success waves-effect">Aceptar</button>
            </div>
        </div>
    </div>
</div>
<!-- MODAL AGREGAR UNIDAD -->
<div id="modal_nueva_undiad" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Unidad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="control-label">Categoría de Unidad</label>
                            <select id="select_categoria_unidad" class="form-control" onChange="get_unidades_negocio()"></select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="control-label">Unidad</label>
                            <select id="unidades_sel" class="form-control" onChange="get_unidades_dependencia_negocio()"></select>
                        </div>
                    </div>
                    
                    <div id="resultado_agregar_unidad" class="col-sm-12" style="display:none">
                        <label class="control-label">Se añadirá:</label>
                        <table class="table table-bordered table-responsive table-sm size11">
                            <thead>
                                <tr>
                                    <th scope="col">Unidad</th>
                                    <th scope="col">Valor</th>
                                </tr>
                            </thead>
                            <tbody id="unidades_por_agregar"></tbody>
                        </table>

                    </div>
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onClick="acept_unidades()">Agregar</button>
            </div>
        </div>
    </div>
</div>
<!-- FIN - MODAL AGREGAR UNIDAD -->

<input type="hidden" value="<?php echo $_GET['id'] ?>" id="id_reserva_open">
<input type="hidden" id="id_proyecto_hidden">
<input type="hidden" id="id_usuario_asignado_hidden">
<input type="hidden" id="estado_reserva_hidden">
<input type="hidden" id="valor_reserva_hidden">
<input type="hidden" id="estado_preaprobado_hidden">

<input type="hidden" id="unidad_pago_hidden">
<input type="hidden" id="total_uf_hidden">
<input type="hidden" id="total_uf_principales_hidden">
<!-- <input type="hidden" id="uf_hidden"> -->
<input type="hidden" id="max_dcto_global_hidden" value="30">
<input type="hidden" id="solo_entero_dcto_global_hidden" value="1">
<input type="hidden" id="promo_hidden">
<input type="hidden" id="id_empresa_activa" value="0">

<div class="bg_detalle_negocio"></div>
<div class="vista_detalle_negocio">
	<div class="header_detalle_negocio">
		<div class="nav_detalle_negocio">

            <div class="btn_negocio btn_negocio_blanco aprobado-disabled" onclick="open_cambio_estado()">ESTADO</div>
			<div class="btn_negocio btn_negocio_rojo aprobado-disabled" onclick="open_rechazo()">RECHAZAR</div>
			<div class="btn_negocio btn_negocio_naranjo aprobado-disabled" onclick="confirmar_anular()">ANULAR</div>

			<div class="btn_close_detalle_negocio" onclick="cerrar_detalle_negocio()"><i class="ri-close-line"></i></div>
		</div>
	</div>
	<div class="body_detalle_negocio">
		<div class="status_detalle_negocio">
			<div>
				<p class="id_negocio">RESERVA</p> 
				<p class="atendido_por">Atendido por: </p>
			</div>			
			<div class="etapa_negocio"></div>
		</div>
        <div id="alert_comentario"></div>
		<div class="body_persona">
			<div class="row">
				<div class="col-sm-7">
					<p class="nombre_persona_detalle_negocio mb5"></p>
					<p class="email_persona_detalle_negocio mb3"></p>
					<p class="telefono_persona_detalle_negocio mb3"></p>
					<p class="rut_persona_detalle_negocio mb0"></p>
				</div>
				<div class="col-sm-5">
					<p class="nombre_proyecto_detalle_negocio mb5"></p>
				</div>
			</div>
		</div>

        <!-- Nav tabs -->
        <ul class="nav nav-tabs nav-border-top nav-border-top-primary nav-justified size12" role="tablist">
            <li role="presentation" class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#cont_tab1" role="tab" aria-selected="true">DETALLE</a></li>
            <li role="presentation" class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#cont_tab2" role="tab" aria-selected="true">FORMA DE PAGO</a></li>
            <li role="presentation" class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#cont_tab3" role="tab" aria-selected="true">INFORMACIÓN</a></li>
            <li role="presentation" class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#cont_tab4" role="tab" aria-selected="true">DOCUMENTOS</a></li>
        </ul>
        <!-- Tab panes -->
        <div class="tab-content text-muted">
            <div role="tabpanel" id="cont_tab1" class="tab-pane active show">
                <div class="p-3">
                    <div class="row mb-2">
                        <div class="col-6">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-info dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                    Descargar 
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item pointer" target="_blank" id="ficha_cliente">Ficha cliente</a>
                                    <a class="dropdown-item pointer" target="_blank" id="doc_reserva">Documento reserva</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 text-end">
                            <button class="btn btn-success btn-sm aprobado-disabled" onclick="open_unidad()"><i class="ri-add-fill"></i>&nbsp;&nbsp;Agregar</button>
                        </div>
                    </div>
                    <table class="table table-sm table-bordered size11">
                        <thead class="table-light">
                            <tr>
                                <!-- <th>Tipología</th> -->
                                <th>Unidad</th>
                                <th>Precio <span class="unidad_pago">UF</span></th>
                                <th>Descuento</th>
                                <!-- <th>Promo</th> -->
                                <th>Total UF</th>
                                <th>Total $</th>
                                <th class="aprobado-disabled"></th>
                            </tr>
                        </thead>
                        <tbody id="cuerpo_unidades_negocio"></tbody>
                        <tbody>
                            <tr>
                                <td colspan="2"><b>Total</b></td>
                                <td align="right"><b class="total_precio_negocio"></b></td>
                                <!-- <td></td> -->
                                <td align="right"><b class="total_descuento_negocio"></b></td>
                                <td align="right"><b class="total_final_negocio"></b></td>
                                <td class="aprobado-disabled"></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="card">
                        <div class="card-header bg-light-subtle">
                            <div class="d-md-flex align-items-center">
                                <h6 class="mb-3 mb-md-0 flex-grow-1">Promociones</h6>
                                <div class="flex-shrink-0">
                                    <div class="d-flex gap-1 flex-wrap">
                                        <button class="btn btn-success btn-sm aprobado-disabled" onclick="guardar_promos()"><span class="ri-save-3-line"></span> Aplicar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="lista_promociones_disponibles" class="list-group"></div>
                        </div>
                        <div class="card-footer bg-light-subtle">
                            <div class="d-md-flex align-items-center">
                                <div class="mb-3 mb-md-0 flex-grow-1">
                                    <div class="d-flex gap-1 flex-wrap">
                                        <!-- <span class="text-muted size11">Descuento máximo:</span>
                                        <span id="dscto_max_text" class="badge bg-info-subtle text-info">0%</span> -->
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="text-muted size11">Total costo en promociones:</span>
                                        <span id="tota_dscto_aplicado_text" class="badge bg-info-subtle text-info">0</span>
                                        <input id="tota_dscto_aplicado_hidden" type="hidden" name="">
                                        <input id="tota_dscto_aplicado_guardado_hidden" type="hidden" name="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>	
            </div>
            <div role="tabpanel" id="cont_tab2" class="tab-pane">
				<div class="p-3">
                    <div class="card">
                        <div class="card-body">
                            <ul class="size11">
                                <li>
                                    Pie ( <select id="porc_pie" class="form-select input_text form-select-sm" onChange="calcular_forma_pago()"></select> ) <b id="pie_uf">438,98 UF</b>, de la siguiente manera: <select id="num_cuotas_pie" class="form-select input_text form-select-sm" onChange="calcular_forma_pago()"><option value="1">1 cuota</option><option value="2">2 cuotas</option></select>
                                    <ul>
                                        <li><b class="mitad_porcent_pie1">5%</b> <span id="nombre_promo">promoción</span> equivalente a <b id="mitad_valor_pie1">182,59 UF</b><span id="texto1_pie">, al momento de la firma de la promesa de compraventa.</span></li>
                                        <li>
                                            <div id="hide_doscuota">
                                                <b class="mitad_porcent_pie2">5%</b> equivalente a <b id="mitad_valor_pie2">219,46 UF</b>, en las fechas que se señalan a continuación:<br>
                                            </div>    
                                            <select id="cant_cuotas" class="form-select input_text form-select-sm" onChange="calcular_forma_pago()"></select> cuotas iguales y equivalentes a <b id="valor_cuota">14.63 UF</b> cuyo primer vencimiento será 30 días transcurridos desde la firma de la promesa de compraventa.
                                        </li>
                                        <li id="cont_promo">
                                            <b class="mitad_porcent_pie2">-%</b> equivalente a <b id="valor_promo">- UF</b><span>, cuotón.</span>
                                        </li>
                                    </ul>
                                </li>
                                <li>Saldo (<b id="porc_saldo">90%</b>) con Crédito Hipotecario o Recursos Propios. <b id="uf_saldo">3.950,22 UF</b>, al momento de la firma de la escritura de compraventa.</li>
                            </ul>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="check_promo">
                                        <label class="form-check-label" for="check_promo">Promoción</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="hstack gap-2 justify-content-end">
                                        <button class="btn btn-success btn-sm aprobado-disabled" onClick="guardar_pago()"><span class="ri-save-3-line"></span> Guardar</button>
                                    </div>
                                </div>
                            </div>
                            
                            
                        </div>
                    </div>
				</div>
            </div>
            <div role="tabpanel" id="cont_tab3" class="tab-pane">
                <div class="p-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="row text-sm">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label>Nacionalidad</label>
                                        <input id="nacionalidad_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Profesión</label>
                                        <input id="profesion_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Estado Civil</label>
                                        <input id="estadocivil_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Domicilio</label>
                                        <input id="domicilio_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Reg. Matrimonial</label>
                                        <input id="regmatrimonial_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Nombre Cónyuge</label>
                                        <input id="nombreconyuge_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Rut Cónyuge</label>
                                        <input id="rutconyuge_extra" class="form-control" type="text">
                                    </div> 
                                </div>
                                
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label>Teléfono Casa</label>
                                        <input id="telefonocasa_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Teléfono Oficina</label>
                                        <input id="telefonooficina_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Teléfono Celular</label>
                                        <input id="telefonocelular_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Tipo de Compra</label>
                                        <input id="tipocompra_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Banco</label>
                                        <input id="banco_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Persona Expuesta Políticamente</label>
                                        <input id="politicamente_extra" class="form-control" type="text">
                                    </div>
                                    <div class="mb-3">
                                        <label>Fecha Promesa</label>
                                        <input id="fecha_promesa" class="form-control fecha" type="date" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button id="btn_guardar_info_adicional" class="btn btn-sm btn-success aprobado-disabled" data-loading-text="Guardando..." onclick="guardar_datos_adicionales()"><span class="ri-save-3-line"></span>&nbsp;&nbsp;Guardar</button>
                        </div>
                    </div>
				</div>
            </div>
            <div role="tabpanel" id="cont_tab4" class="tab-pane">
                <div class="p-3">
                    <div id="cont_new_doc" class="panel colourable text-sm" style="display:none">

                        <div class="card">
                            <div class="card-header"> 
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">Nuevo Documento Adjunto</h6>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <ul class="list-inline card-toolbar-menu d-flex align-items-center mb-0">
                                            <li class="list-inline-item">
                                                <button class="btn btn-sm btn-danger" onclick="cerrar_doc()"><span class="ri-close-line"></span>&nbsp;&nbsp;Cancelar</button>
                                            </li>
                                            <li class="list-inline-item">
                                                <button class="btn btn-sm btn-success" onclick="guardar_documento()"><span class="ri-save-3-line"></span>&nbsp;&nbsp;Guardar</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <label class="control-label text-left">Documento:</label>
                                <form class="dropzone">
                                    <div class="fallback"><input name="file" type="file" multiple /></div>
                                    <div class="dz-message needsclick">
                                        <div class="mb-3">
                                            <i class="display-4 text-muted ri-upload-cloud-2-fill"></i>
                                        </div>

                                        <h4>Suelte los archivos aquí para cargarlos</h4>
                                    </div>
                                </form>
                            </div>
                        </div>

                        
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <div class="table-caption text-end">
                                <button class="btn btn-sm btn-success" onclick="open_nuevo_doc()"><span class="mdi mdi-paperclip"></span> Adjuntar</button>
                            </div>
                        </div>
                    </div>
                    <table class="table table-sm table-bordered size11">
                        <thead>
                            <tr>
                                <th>Documento</th>
                                <th>Fecha</th>
                                <th width="76">Descargar</th>
                                <th width="65">Eliminar</th>
                            </tr>
                        </thead>
                        <tbody id="bodytable_documento"></tbody>
                    </table>
                </div>
            </div>
        </div>

	</div>
</div>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Reservas</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Bróker</a></li>
                            <li class="breadcrumb-item active">Reservas</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-12">
                <div class="card" id="applicationList">

                    <div class="card-body border border-dashed border-end-0 border-start-0">
                        <form>
                            <div class="row g-3">
                                
                                <div class="col-xxl-2 col-sm-4">
                                    <div>
                                        <select class="form-select" id="id_empresa">
                                            <!-- <option value="">Empresa</option> -->
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-xxl-2 col-sm-4">
                                    <div>
                                        <select class="form-select" id="id_proyecto">
                                            <option value="">Proyecto</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col text-end">
                                    <button class="btn btn-info" onclick="exportar()"><i class="ri-download-2-line"></i> Descarga completa</button>
                                </div>

                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div id="container_table" class="card-body"></div>
                </div>
            </div>
        </div>

    </div>
    <!-- container-fluid -->
</div>
<?php include('footer.php');?>
<script src="assets/cdn/datatables/jquery.dataTables.min.js"></script>
<script src="assets/cdn/datatables/dataTables.bootstrap5.min.js"></script>
<script src="assets/cdn/datatables/dataTables.responsive.min.js"></script>
<script src="assets/cdn/datatables/dataTables.buttons.min.js"></script>
<script src="assets/cdn/datatables/buttons.print.min.js"></script>
<script src="assets/cdn/datatables/buttons.html5.min.js"></script>
<script src="assets/cdn/datatables/vfs_fonts.js"></script>
<script src="assets/cdn/datatables/pdfmake.min.js"></script>
<script src="assets/cdn/datatables/jszip.min.js"></script>
<!-- <script src="assets/js/pages/datatables.init.js"></script> -->

<script src="assets/libs/dropzone/dropzone-min.js"></script>

<script>
$("#Broker").addClass("show");
$("#menu_reservas").addClass("active");
$("#menu_Broker").addClass("active");
$("#menu_Broker").attr("aria-expanded", "true");    

var array_documentos = new Array();
var array_unidades_candidatos = new Array(); 
var array_unidades = new Array();
$(document).ready(function(){
    $('.tabla_datos').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json"
        },
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'print'
        ]
    });
    //$('.mydatepicker').datepicker();

    $('.telefono_mask').mask('(+00) 0 0000 0000');
    $(".rut_mask").mask("00.000.000-h", { reverse: true, translation: { "h": { pattern: /[0-9|k]/, optional: false } } });

    $('#id_proyecto').change(function() {
        localStorage.setItem('id_proyecto', $('#id_proyecto').val());
        get_registros();
    });

    $('#check_promo').on('change', function(event){
        if($('#check_promo').prop('checked')){
			$('#num_cuotas_pie').val(2);
		}
		calcular_forma_pago();
    });
    $('#id_empresa').change(function() {
        localStorage.setItem('id_empresa', $('#id_empresa').val());
        $('#id_empresa_activa').val($('#id_empresa option:selected').val());
        lista_proyecto('id_proyecto', 1);
    });
    
    lista_empresa('id_empresa', 0);
    setTimeout(() => {
        verificar_open_reserva();
    }, 1000);
    //icheckfirstinit();
    llenar_selects();
    

    $('.dropzone').dropzone({
		url: "lib/upload_documento.php",
		paramName: "Filedata", // The name that will be used to transfer the file
		maxFilesize: 100.0, // MB
		maxFiles: 100,
		addRemoveLinks : true,
		dictResponseError: "No se puede subir el documento",
		autoProcessQueue: true,
		success: function(a, b, c){
			array_documentos.push({nombre:a.name, url:b});
			//$('#documento_upload_hidden').val(b);
		}
	});	
    $('#estado_reserva_cambio').change(function(){
        var estado_selected = $('#estado_reserva_cambio').val();
        if(estado_selected==3){
            $('#fecha_promesa_estado').show();
        }else{
            $('#fecha_promesa_estado').hide();
        }
    });
});
function get_promociones_disponibles(promociones_activas){

    var id_proyecto = $('#id_proyecto_hidden').val();
    var api = new Api('promocion', 'ver_registros');

    var datos = {};
    datos.estado = 1;
    datos.id_proyecto = id_proyecto;
    
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                var total_uf_principales = parseFloat($('#total_uf_principales_hidden').val());
                var html='';
                var acum_dscto=0;
                for (var key in resp.registros) {
                    if($.inArray(resp.registros[key].id_promocion, promociones_activas)==-1){
                        var checked = '';
                    }else{
                        var checked = 'checked';
                        if(resp.registros[key].modo_dscto_promocion=='UF'){
                            acum_dscto = acum_dscto + resp.registros[key].porcentaje_dscto_promocion;
                        }else{
                            acum_dscto = acum_dscto + (total_uf_principales*resp.registros[key].porcentaje_dscto_promocion/100);
                        }
                    }
                    if(resp.registros[key].modo_dscto_promocion=='UF'){
                        var costo_html = '<span class="badge bg-primary">UF '+resp.registros[key].porcentaje_dscto_promocion+'</span>';
                    }else{
                        var costo_html = '<span class="badge bg-primary">'+resp.registros[key].porcentaje_dscto_promocion+'%</span>';
                    }
                    html+='<label class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">'+
                                '<div class="size11">'+
                                    '<input class="form-check-input me-1 aprobado-disabled promo-check" type="checkbox" data-nombre="'+resp.registros[key].nombre_promocion+'" data-dscto="'+resp.registros[key].porcentaje_dscto_promocion+'" data-modo="'+resp.registros[key].modo_dscto_promocion+'" value="'+resp.registros[key].id_promocion+'" '+checked+'>'+
                                    resp.registros[key].nombre_promocion+
                                '</div>'+
                                costo_html+
                            '</label>';
                }
            } else {
                html='';
            }
            $('#lista_promociones_disponibles').html(html);
            $('#tota_dscto_aplicado_text').html('UF '+acum_dscto);
            $('#tota_dscto_aplicado_hidden').val(acum_dscto);
            $('#tota_dscto_aplicado_guardado_hidden').val(acum_dscto);

            $('.promo-check').change(function(){
                calcular_descuento_promo();
            });

            //get_detalle_unidades_negocio();
        },
        function(resp) {
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'GET'
    );   
}
function calcular_descuento_promo(){
    var dscto_max_proyecto = parseFloat($('#max_dcto_global_hidden').val());
    var total_uf_principales = parseFloat($('#total_uf_principales_hidden').val());
    var acum_dscto = 0;
    $('.promo-check:checked').each(function(index, el) {
        var $el = $(el);
        var valor = $el.val();
        var dscto = $el.attr('data-dscto');
        var modo = $el.attr('data-modo');
        if(modo=='UF'){
            acum_dscto = acum_dscto + parseFloat(dscto);
        }else{
            acum_dscto = acum_dscto + (total_uf_principales*dscto/100);
        }
        
    });
    $('#tota_dscto_aplicado_text').html('UF '+acum_dscto);
    $('#tota_dscto_aplicado_hidden').val(acum_dscto);

    // if(dscto_max_proyecto < acum_dscto){
    //     $('#tota_dscto_aplicado_text').removeClass('text-info');
    //     $('#tota_dscto_aplicado_text').addClass('text-danger');
    // }else{
    //     $('#tota_dscto_aplicado_text').removeClass('text-danger');
    //     $('#tota_dscto_aplicado_text').addClass('text-info');
    // }
}
function guardar_promos(){
    var id_reserva = $('#id_reserva_open').val();
    var dscto_max_proyecto = parseFloat($('#max_dcto_global_hidden').val());
    var id_promociones = [];
    var acum_dscto = 0;
    $('.promo-check:checked').each(function(index, el) {
        var $el = $(el);
        var id_promocion = $el.val();
        var dscto = $el.attr('data-dscto');
        var nombre = $el.attr('data-nombre');
        acum_dscto = acum_dscto + parseFloat(dscto);

        var promo={
            id:id_promocion,
            nombre:nombre,
            descuento:dscto
        };

        id_promociones.push(promo);
    });
    var datos = {};
    datos.id = id_reserva;
    datos.promociones = id_promociones;
    var api = new Api("reserva", "ingresar_promocion");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                msg('Aplicado correctamente.','success');
                $('#tota_dscto_aplicado_guardado_hidden').val(acum_dscto);
                //get_detalle_unidades_negocio();
            }else{
                msg('Error, intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function llenar_selects(){
    var html='';
    for(var i=0;i<101;i++){
        html+='<option value="'+i+'">'+i+'%</option>';
    }
    $('#porc_pie').html(html);
    
    var html='';
    for(var i=1;i<51;i++){
        html+='<option value="'+i+'">'+i+'</option>';
    }
    $('#cant_cuotas').html(html);
} 
function calcular_forma_pago(){
    var valor_reserva = $('#valor_reserva_hidden').val();
    var porcent_pie = $('#porc_pie').val();//
    var cant_cuotas = $('#cant_cuotas').val();//
    var unidad_pago = $('#unidad_pago_hidden').val();//
    if(unidad_pago=='UF'){
        var uf = $('#uf_hidden').val();//
    }else{
        var uf = 1;
    }
    var total_uf = $('#total_uf_hidden').val();//
    var num_cuotas_pie = $('#num_cuotas_pie').val();//
    var pie_total = (total_uf*porcent_pie)/100;
    var mitad_porcent_pie = porcent_pie/num_cuotas_pie;
    var pie_parcial = pie_total/num_cuotas_pie;
    
    var porcent_saldo = 100-porcent_pie;
    var uf_saldo = (total_uf*porcent_saldo)/100;
    var valor_reserva_uf = valor_reserva/uf;

	if($('#check_promo').prop('checked')){
		var valor_cuota = (pie_parcial/2)/cant_cuotas;
	}else{
		var valor_cuota = pie_parcial/cant_cuotas;
	}

    $('#pie_uf').html(roundN(pie_total)+' '+unidad_pago);
    $('.mitad_porcent_pie1').html((mitad_porcent_pie)+'%');
    $('#mitad_valor_pie1').html(roundN(pie_parcial-valor_reserva_uf)+' '+unidad_pago);
    
    if(num_cuotas_pie==2){
        $('#texto1_pie').html(' (se descuenta valor reserva), al momento de la firma de la promesa de compraventa.');
        $('#hide_doscuota').show();
        $('#valor_cuota').html(roundN(valor_cuota)+' '+unidad_pago);
    }else{
        $('#texto1_pie').html(' (se descuenta valor reserva), en las fechas que se señalan a continuación:');
        $('#hide_doscuota').hide();
        $('#valor_cuota').html(roundN((pie_parcial-valor_reserva_uf)/cant_cuotas)+' '+unidad_pago);
		$('#check_promo').prop('checked', false);
    }

	if($('#check_promo').prop('checked')){
		$('.mitad_porcent_pie2').html((mitad_porcent_pie/2)+'%');
		$('#mitad_valor_pie2').html(roundN(pie_parcial/2)+' '+unidad_pago);
		$('#valor_promo').html(roundN(pie_parcial/2)+' '+unidad_pago);
		$('#cont_promo').show();
		$('#nombre_promo').show();
	}else{
		$('.mitad_porcent_pie2').html(mitad_porcent_pie+'%');
		$('#mitad_valor_pie2').html(roundN(pie_parcial)+' '+unidad_pago);
		$('#valor_promo').html('0 '+unidad_pago);
		$('#cont_promo').hide();
		$('#nombre_promo').hide();
	}


    $('#porc_saldo').html(porcent_saldo+'%');
    $('#uf_saldo').html(roundN(uf_saldo)+' '+unidad_pago); 
}
function verificar_open_reserva(){
    var reserva_open = $('#id_reserva_open').val();
    if(reserva_open>0){
        open_reserva(reserva_open);
    }
}
function format_fecha(fecha){
    var fecha_only = fecha.split(' ');
    var f = fecha_only[0].split('-');
    return f[2]+'-'+f[1]+'-'+f[0];
}
function lista_empresa(div, id_empresa) {
    if (id_empresa == '') {
        id_empresa = 0;
    }
    var api = new Api('empresa', 'ver_registros');
    var datos = {};
    datos.estado = 1;
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                //console.log(resp);
                var id_empresa_activa = '';
                for (var key in resp.registros) {
                    if (id_empresa == 0 && key == 0) {
                        id_empresa_activa = resp.registros[key].id;
                        $('#id_empresa_activa').val(id_empresa_activa);
                    } else {
                        if (resp.registros[key].id == id_empresa) {
                            id_empresa_activa = resp.registros[key].id;
                            $('#id_empresa_activa').val(id_empresa_activa);
                        }else{
                            if(localStorage.getItem('id_empresa')==resp.registros[key].id){
                                id_empresa_activa = localStorage.getItem('id_empresa');
                                $('#id_empresa_activa').val(localStorage.getItem('id_empresa'));
                            }
                        }
                    }
                    $("#" + div).append(
                        '<option value="' + resp.registros[key].id + '">' + resp.registros[key].nombre + "</option>"
                    );
                }
                $('#' + div).val(id_empresa_activa);
                lista_proyecto('id_proyecto', 1);
            }
        },
        function(resp) {
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'GET'
    );
}
function lista_proyecto(div, traer_datos) {
    var id_empresa = $('#id_empresa_activa').val();
    var api = new Api('proyecto', 'ver_registros');

    var datos = {};
    datos.estado = 1;
    datos.id_empresa = id_empresa;
    
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                var selected = '';
                var id_proyecto_activo = '';
                $("#" + div).html('');
                $("#"+div).append('<option value="">Todos los proyectos</option>');
                for (var key in resp.registros) {
                    if(localStorage.getItem('id_proyecto')==resp.registros[key].id){
                        selected = 'selected';
                        id_proyecto_activo = localStorage.getItem('id_proyecto');
                        fecha_inicio = resp.registros[key].inicio_venta;
                    }else{
                        selected = '';
                    }

                    $("#"+div).append('<option value="' + resp.registros[key].id + '" '+selected+'>' + resp.registros[key].nombre + "</option>");
                }
            } else {
                $("#" + div).html('');
            }

            if(traer_datos==1){
                get_registros();
            }
        },
        function(resp) {
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'GET'
    );
}
function get_registros(){
    var tipo_usuario = sessionStorage.getItem("user_id_tipo_usuario");
    var id_usuario = sessionStorage.getItem("user_id");
    
    var datos = {};
    datos.id_proyecto = $('#id_proyecto').val();
    datos.estado = 1;

    if(tipo_usuario==3){
        datos.id_usuario = id_usuario;
    }

    var api = new Api("reserva", "ver_registros");
    api.request(
        datos,
        function (resp) {
			
            var html = '<table class="tabla_datos table table-bordered dt-responsive nowrap table-striped align-middle size10" cellspacing="0" width="100%">'+
                            '<thead>'+
                                '<tr>'+
                                    '<th>ID</th>'+
                                    '<th>Nombre</th>'+
                                    '<th>Apellido</th>'+
                                    '<th>Email</th>'+
                                    '<th>Teléfono</th>'+
                                    '<th>Rut</th>'+
                                    '<th>Proyecto</th>'+
									'<th>Unidades</th>'+
                                    '<th>Fecha Reserva</th>'+
                                    '<th>Estado</th>'+
                                    '<th></th>'+
                                '</tr>'+
                            '</thead><tbody>';
            for(var i=0;i<resp.registros.length;i++){

                if(resp.registros[i].estado==2){
                    var estado_etiqueta = '<span class="badge bg-danger">RECHAZADO</span>';
                }else{
                    switch(resp.registros[i].estado_preaprobado){
                        case 0:
                            var estado_etiqueta = '<span class="badge bg-primary">PENDIENTE</span>';
                        break;
                        case 1:
                            var estado_etiqueta = '<span class="badge bg-success">APROBADO</span>';
                        break;
                        case 3:
                            var estado_etiqueta = '<span class="badge bg-info">PROMESADO</span>';
                        break;
                    }
                }
                
                var unidades = '<ul class="pl20">';
                for(var j=0;j<resp.registros[i].detalle_reserva.length;j++){
                    unidades +='<li>'+resp.registros[i].detalle_reserva[j].tipo_unidad+' '+resp.registros[i].detalle_reserva[j].nombre_unidad+'</li>';
                }
                unidades += '</ul>';

                html+='<tr>'+
                            '<td>'+resp.registros[i].id_reserva+'</td>'+
                            '<td>'+resp.registros[i].nombre_reserva+'</td>'+
                            '<td>'+resp.registros[i].apellido_reserva+'</td>'+
                            '<td>'+resp.registros[i].email_reserva+'</td>'+
                            '<td>'+resp.registros[i].telefono_reserva+'</td>'+
                            '<td>'+resp.registros[i].rut_reserva+'</td>'+
                            '<td>'+resp.registros[i].nombre_proyecto+'</td>'+
							'<td>'+unidades+'</td>'+
                            '<td>'+format_fecha(resp.registros[i].fecha_registro)+'</td>'+
                            '<td>'+estado_etiqueta+'</td>'+
                            '<td class="text-nowrap text-center">'+
                                '<button onclick="open_reserva('+resp.registros[i].id_reserva+')" type="button" class="btn btn-primary btn-sm"><i class="ri-search-line"></i></button>'+
                            '</td>'+
                        '</tr>';
            }
            html+='</tbody></table>';
            $('#container_table').html(html);
            
            $('.tabla_datos').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json"
                },
                dom: 'Bfrtip',
                order: [[0, 'desc']],
                buttons: [
                    'copy', 'csv', 'excel', 'print'
                ]
            });
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function open_reserva(id){
    $('#alert_comentario').html('');
    var datos = {};
    datos.id = id;
    var api = new Api("reserva", "ver_registros");
    api.request(
        datos,
        function (resp) {
            //console.log(resp.registros[0]);
            $('#id_reserva_open').val(resp.registros[0].id_reserva);
			$('#estado_reserva_hidden').val(resp.registros[0].estado);
			$('#valor_reserva_hidden').val(resp.registros[0].uf_reserva);
			$('#id_proyecto_hidden').val(resp.registros[0].id_proyecto);
			$('#id_usuario_asignado_hidden').val(resp.registros[0].id_usuario);
			$('#estado_preaprobado_hidden').val(resp.registros[0].estado_preaprobado);
            
			$('.nombre_persona_detalle_negocio').html(resp.registros[0].nombre_reserva+' '+resp.registros[0].apellido_reserva);
			$('.email_persona_detalle_negocio').html(resp.registros[0].email_reserva);
			$('.telefono_persona_detalle_negocio').html('Teléfono: '+resp.registros[0].telefono_reserva);
			$('.rut_persona_detalle_negocio').html('RUT: '+$.formatRut(resp.registros[0].rut_reserva));
			$('.id_negocio').html('RESERVA #'+resp.registros[0].id_reserva);
			$('.atendido_por').html('Atendido por: <span onclick="open_cambio_atendido()" class="link-info cursor-pointer">'+resp.registros[0].usuario.nombre+' '+resp.registros[0].usuario.apellido_paterno +' <i class="ri-pencil-fill"></i></span>');
			$('.nombre_proyecto_detalle_negocio').html('<i>Proyecto</i><br>'+resp.registros[0].nombre_proyecto);
            switch(resp.registros[0].estado_preaprobado){
                case 0:
                    $('.status_detalle_negocio').css('background-color', '#FFE5E5');
                    $('.etapa_negocio').html('Pendiente');
                break;
                case 1:
                    $('.status_detalle_negocio').css('background-color', '#E5FBE5');
                    $('.etapa_negocio').html('Aprobado');
                break;
                case 3:
                    $('.status_detalle_negocio').css('background-color', '#bff6ff');
                    $('.etapa_negocio').html('Promesado');
                    $('#fecha_promesa_estado').show();
                break;
            }

			//$('#valor_reserva').html(formatNumber(resp.registros[0].valor_reserva));
			//$('#valor_uf_nota').html('UF '+resp.registros[0].uf_format);
			//$('#fecha_nota').html(resp.registros[0].fecha_hoy);
			//$('#nombre_cuenta').html('Cuenta: <b>'+resp.registros[0].nombre_cuenta+'</b>');
			//$('#banco_cuenta').html('Nombre de banco: <b>'+resp.registros[0].banco_cuenta+'</b>');
			//$('#rut_cuenta').html('RUT: <b>'+resp.registros[0].rut_cuenta+'</b>');
			//$('#numero_cuenta').html('Número Cuenta Corriente: <b>'+resp.registros[0].numero_cuenta+'</b>');
			//$('#email_cuenta').html('Correo: <b>'+resp.registros[0].email_cuenta+'</b>');
			//$('#horario').html(resp.registros[0].horario);
			//$('#pagina_web').html(resp.registros[0].pagina_web);

			$('#nacionalidad_extra').val(resp.registros[0].nacionalidad_reserva);
			$('#profesion_extra').val(resp.registros[0].profesion_reserva);
			$('#estadocivil_extra').val(resp.registros[0].estadocivil_reserva);
			$('#domicilio_extra').val(resp.registros[0].domicilio_reserva);
			$('#regmatrimonial_extra').val(resp.registros[0].regmatrimonial_reserva);
			$('#nombreconyuge_extra').val(resp.registros[0].nombreconyuge_reserva);
			$('#rutconyuge_extra').val(resp.registros[0].rutconyuge_reserva);
			$('#telefonocasa_extra').val(resp.registros[0].telefonocasa_reserva);
			$('#telefonooficina_extra').val(resp.registros[0].telefonooficina_reserva);
			$('#telefonocelular_extra').val(resp.registros[0].telefonocelular_reserva);
			$('#tipocompra_extra').val(resp.registros[0].tipocompra_reserva);
			$('#banco_extra').val(resp.registros[0].banco_reserva);
			$('#politicamente_extra').val(resp.registros[0].politicamente_reserva);
			$('#fecha_promesa').val(resp.registros[0].fecha_promesa_reserva);

			$('#porc_pie').val(resp.registros[0].porcentaje_pie_reserva);
			if(resp.registros[0].cuotas_reserva>0){
				$('#cant_cuotas').val(resp.registros[0].cuotas_reserva);
			}
			if(resp.registros[0].cuotas_pie>0){
				$('#num_cuotas_pie').val(resp.registros[0].cuotas_pie);
			}
            
			if(resp.registros[0].promo_reserva=='1'){
                $('#check_promo').prop('checked', true);
			}else{
                $('#check_promo').prop('checked', false);
			}

            // if(resp.registros[0].dscto24d_reserva=='1'){
            //     $('#check_dscto24d').prop('checked', true);
			// }else{
            //     $('#check_dscto24d').prop('checked', false);
            // }
			// if(resp.registros[0].arriendo_asegurado_reserva=='1'){
            //     $('#check_arriendo').prop('checked', true);
			// }else{
            //     $('#check_arriendo').prop('checked', false);
			// }

            if(resp.registros[0].proyecto.max_dscto_proyecto==0){
                var dscto_max = 30;
            }else{
                var dscto_max = resp.registros[0].proyecto.max_dscto_proyecto;
            }

			$('#unidad_pago_hidden').val('UF');
			$('#max_dcto_global_hidden').val(dscto_max);
			$('#dscto_max_text').html(dscto_max+'%');
			$('#solo_entero_dcto_global_hidden').val(1);

            $('#ficha_cliente').attr('href','ficha_cliente/'+resp.registros[0].id_reserva);
            $('#doc_reserva').attr('href','documento_reserva/'+resp.registros[0].id_reserva);

            var promociones_activas = [];
            resp.registros[0].reserva_promocion.forEach(element => {
                if(element.estado==1){
                    promociones_activas.push(element.id_promocion);
                }
            });
			get_detalle_unidades_negocio(promociones_activas);
			get_documentos();
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );

    $('.vista_detalle_negocio').animate({width:'90%'},100);
    $('.bg_detalle_negocio').fadeIn(200);
}
function open_cambio_atendido(){
    get_tipo_usuario();
    $('#modal-asignacion').modal('show');
}
function get_tipo_usuario(){
    var datos = {};
    datos.estado=1;
    var api = new Api("tipo_usuario", "ver_registros");
    api.request(
        datos,
        function (resp) {
            if(resp.estado==1){
                var html = '';
                for(var i=0;i<resp.registros.length;i++){
                    if((resp.registros[i].id==2) || (resp.registros[i].id==3)){
                        html+='<option value="'+resp.registros[i].id+'">'+resp.registros[i].nombre+'</option>';
                    }
                }
                $('#sel_tipo_usuario').html(html); 
                get_usuarios();
            }else{
                msg('No existen tipos de usuario disponibles','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function get_usuarios(){
    var tipo_usuario = $('#sel_tipo_usuario').val();
    var id_usuario_asignado = $('#id_usuario_asignado_hidden').val();

    var datos = {};
    datos.id_tipo_usuario = tipo_usuario;
    var api = new Api("broker", "ver_registros");
    api.request(
        datos,
        function (resp) {
            //$('#nombre').val(resp.registros[0].nombre_broker);
            var html = '';
            var selected='';
            for(var i=0;i<resp.registros.length;i++){
                if(resp.registros[i].id==id_usuario_asignado){
                    selected = 'selected';
                }else{
                    selected = '';
                }
                html+='<option value="'+resp.registros[i].id+'" '+selected+'>'+resp.registros[i].nombre+' '+resp.registros[i].apellido_paterno+'</option>';
            }
            $('#sel_broker').html(html);
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function reasignar(){
    var id_usuario = $('#sel_broker').val();
    var id_reserva = $('#id_reserva_open').val();
    var datos = {};
    datos.id_usuario = id_usuario; 
    datos.id_reserva = id_reserva; 
    var api = new Api("reserva", "reasignar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado==1){
                var nombre = $("#sel_broker option:selected").text();
                $('#id_usuario_asignado_hidden').val(id_usuario);
                $('.atendido_por').html('Atendido por: <span onclick="open_cambio_atendido()" class="link-info cursor-pointer">'+nombre+' <i class="ri-pencil-fill"></i></span>');
                msg('Asignado correctamente.','success');
                $('#modal-asignacion').modal('hide');
            }else{
                msg('Error, volver a intentarlo más tarde.','error');
            }   
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function get_detalle_unidades_negocio(promociones_activas=[]){
    var id_reserva = $('#id_reserva_open').val();
	var unidad_pago = $('#unidad_pago_hidden').val();

    var datos = {};
    datos.id = id_reserva;
    var api = new Api("detalle_reserva", "ver_registros");
    api.request(
        datos,
        function (resp) {
            //console.log(resp)
            array_unidades = new Array(); 
			var max_dcto = $('#max_dcto_global_hidden').val();
            var solo_entero_dcto_global = $('#solo_entero_dcto_global_hidden').val();
            var uf = $('#uf_hidden').val();
			var html='';
			var acum_total_precio = 0;
			var acum_total_descuento = 0;
			var acum_total_descuento_principales = 0;
			var acum_total_final = 0;
            // var tota_dscto_promo_aplicado = parseFloat($('#tota_dscto_aplicado_guardado_hidden').val());
            for(var i=0;i<resp.registros.length;i++){

				var precio_u = resp.registros[i].precio_detalle_reserva;
                if((resp.registros[i].tipo_unidad=='Departamento')||(resp.registros[i].tipo_unidad=='Local')){
                    // var dscto_promo_text = tota_dscto_promo_aplicado+'%';
                    var dscto_aplicado = parseFloat(resp.registros[i].descuento_detalle_reserva);
                    var info_unidad = ' <i class="ri-information-line info_unidad" data-toggle="popover" data-trigger="focus" title="'+resp.registros[i].unidad.tipologia+'<br>'+resp.registros[i].unidad.orientacion+'"></i>';
                }else{
                    var dscto_aplicado = parseFloat(resp.registros[i].descuento_detalle_reserva);
                    // var dscto_promo_text = '';
                    var info_unidad = '';
                }

				var dscto_num = Math.round((parseFloat(precio_u) * dscto_aplicado)/100);
				var total = precio_u - dscto_num;

				if(unidad_pago=='CLP'){
					unidad_pago = '$';
					var total_pesos = total;
				}else{
					var total_pesos = uf * total;
				}
				

				var option_select = '';
				var maximo = parseInt(max_dcto);
                if(solo_entero_dcto_global==0){
                    var aum = 1;
                }else{
                    var aum = 0.1;
                }
				for(var j=0;j<=maximo;j=j+aum){
                    j = Math.round(j * 10) / 10;//FIX J
					if(resp.registros[i].descuento_detalle_reserva==j){
						option_select += '<option value="'+j+'" selected>'+j+'%</option>';
					}else{
						option_select += '<option value="'+j+'">'+j+'%</option>';
					}
				}
				// if(parseInt(resp.registros[i].id_group_dep)>=parseInt(id_group_dep_global)){
				// 	id_group_dep_global = parseInt(resp.registros[i].id_group_dep) + 1;
				// }
				var data_unidad = {
					id_detalle_reserva: resp.registros[i].id_detalle_reserva,
					id_unidad: resp.registros[i].id_unidad,
                    id_unidad_mobysuite: resp.registros[i].unidad.id_mobysuite,
					nombre_categoria_unidad: resp.registros[i].tipo_unidad,   
					numero_unidad: resp.registros[i].nombre_unidad,
					precio_unidad: resp.registros[i].precio_detalle_reserva,
					descuento: resp.registros[i].descuento_detalle_reserva
				};
				array_unidades.push(data_unidad);
				
				html+='<tr>'+
						// '<td>'+resp.registros[i].unidad.tipologia+'</td>'+
						'<td valign="middle">'+resp.registros[i].tipo_unidad+' '+resp.registros[i].nombre_unidad+info_unidad+'</td>'+
						'<td align="right" width="110">'+
                            '<div class="input-group input-group-sm">'+
                                '<input type="text" id="edit_precio_'+resp.registros[i].id_detalle_reserva+'" class="form-control" value="'+(precio_u)+'"></input>'+
                                '<button type="button" onclick="save_precio('+resp.registros[i].id_detalle_reserva+')" class="btn waves-effect waves-light btn-primary"><i class="ri-pencil-fill"></i></button>'+
                            '</div>'+
                        '</td>'+
						'<td align="right">'+
							'<select id="dcto_'+resp.registros[i].id_detalle_reserva+'" data-tipo="'+resp.registros[i].tipo_unidad+'" class="form-select-sm select_dcto" onchange="edit_dscto('+resp.registros[i].id_detalle_reserva+')">'+option_select+'</select>'+
						'</td>'+
						// '<td align="center" valign="middle">'+dscto_promo_text+'</td>'+
						'<td align="right" valign="middle">'+formatNumber(total)+'</td>'+
						'<td align="right" valign="middle">'+formatNumber(total_pesos)+'</td>'+
						'<td align="center" class="aprobado-disabled"><button class="btn btn-danger btn-sm" onclick="confirmar_eliminar('+resp.registros[i].id_detalle_reserva+','+resp.registros[i].unidad.id_mobysuite+')"><i class="ri-delete-bin-line"></i></td>'+
					'</tr>';
                if((resp.registros[i].tipo_unidad=='Departamento')||(resp.registros[i].tipo_unidad=='Local')){
                    acum_total_descuento_principales = acum_total_descuento_principales + total;
                }
				acum_total_precio = acum_total_precio + parseInt(precio_u);
				acum_total_descuento = acum_total_descuento + total;
				acum_total_final = acum_total_final + total_pesos;
			}
			$('.total_precio_negocio').html(unidad_pago+' '+formatNumber(acum_total_precio));
			$('.total_descuento_negocio').html(unidad_pago+' '+formatNumber(acum_total_descuento));
			$('.total_final_negocio').html('$ '+formatNumber(acum_total_final));
			$('#cuerpo_unidades_negocio').html(html);

			$('#total_uf_hidden').val(acum_total_descuento);
			$('#total_uf_principales_hidden').val(acum_total_descuento_principales);

            /*
            $('.disabled_admin').prop( "disabled", true );

			$('#cont_tab1 input').prop( "disabled", true );
            $('#cont_tab1 select').prop( "disabled", true );
            $('#cont_tab2 input').prop( "disabled", true );
            $('#cont_tab2 select').prop( "disabled", true );
            $('#cont_tab3 input').prop( "disabled", true );
            $('#cont_tab3 select').prop( "disabled", true );

            $('#cont_tab3 .fecha').prop( "disabled", false );
            */

			calcular_forma_pago();
            get_promociones_disponibles(promociones_activas);

            $('.info_unidad').popover({
                container: 'body',
                trigger: 'hover',
                html:true
            });
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );

}
function save_precio(id_detalle_reserva){
    var precio = $('#edit_precio_'+id_detalle_reserva).val();
    var datos = {};
        datos.id_detalle_reserva = id_detalle_reserva;
        datos.precio = precio;
    var api = new Api("detalle_reserva", "modificar_precio");
    api.request(
        datos,
        function (resp) {
            if(resp.estado==1){
                get_detalle_unidades_negocio();
                msg('Guardado correctamente.','success');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function get_categoria_unidad(){
    var id_proyecto = $('#id_proyecto_hidden').val();
    var datos = {};
    datos.id_proyecto = id_proyecto;
    var api = new Api("unidad", "ver_tipos");
    api.request(
        datos,
        function (resp) {
            var html='<option value="">Seleccione un tipo unidad</option>';
			for(var i=0;i<resp.registros.length;i++){
                html+='<option value="'+resp.registros[i].tipo+'">'+resp.registros[i].tipo+'</option>';
			}
			$('#select_categoria_unidad').html(html); 
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function verificar_unidad_ya_agregada(id_unidad){
    for(var i=0;i<array_unidades.length;i++){
        if(array_unidades[i].id_unidad==id_unidad){
           return i;
        }
    }
    return -1;
} 
function open_unidad(){  
	get_categoria_unidad();
	$('#unidades_por_agregar').html('');
	$('#unidades_sel').html('');
	$('#resultado_agregar_unidad').hide();
	$('#modal_nueva_undiad').modal('show');
}
function get_unidades_negocio(){
    var id_proyecto = $('#id_proyecto_hidden').val();
    var tipo = $('#select_categoria_unidad').val();
    var id_usuario = sessionStorage.getItem("user_id");
    var datos = {};
    datos.id_proyecto = id_proyecto;
    datos.estado_unidad = 1;
    datos.tipo = tipo;
    //datos.id_usuario = id_usuario;
    var api = new Api("unidad", "ver_registros_admin");
    api.request(
        datos,
        function (resp) {
            if(resp.estado==1){
                var html='<option value="">Seleccione una unidad</option>';
                for(var i=0;i<resp.registros.length;i++){
                    if(verificar_unidad_ya_agregada(resp.registros[i].id)=='-1'){
                        html+='<option value="'+resp.registros[i].id+'">'+resp.registros[i].numeto_depto+'</option>';
                    }            
                }
            }else{
                var html='<option value="">Seleccione una unidad</option>';
            }
			$('#unidades_sel').html(html);
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function get_unidades_dependencia_negocio(){
    var id_unidad = $('#unidades_sel').val();
    var unidad_pago = $('#unidad_pago_hidden').val();
    if(id_unidad==''){
       $('#unidades_por_agregar').html('');
       $('#resultado_agregar_unidad').hide();
    }else{
        var datos = {};
        datos.id = id_unidad;
        var api = new Api("unidad", "ver_registros_admin");
        api.request(
            datos,
            function (resp) {
                //console.log(resp);
    
                if(resp.estado==1){
                    array_unidades_candidatos = new Array();
                    var html='';
                    
                    for(var i=0;i<resp.registros.length;i++){
                        html+='<tr>'+
                                '<td>'+resp.registros[i].tipo+' '+resp.registros[i].numeto_depto+'</td>'+
                                '<td>'+formatNumber(resp.registros[i].precio_broker)+' '+unidad_pago+'</td>'+
                            '</tr>';

                        var data_unidad = {
                            id_detalle_reserva:0,
                            id_unidad: resp.registros[i].id,
                            id_unidad_mobysuite: resp.registros[i].id_mobysuite,
                            nombre_categoria_unidad: resp.registros[i].tipo,
                            numero_unidad: resp.registros[i].numeto_depto,
                            precio_unidad: parseFloat(resp.registros[i].precio_broker),
                            descuento: 0
                        };
                        array_unidades_candidatos.push(data_unidad);
                    }
                    
                }else{
                    var html='';
                }
                $('#unidades_por_agregar').html(html);
                $('#resultado_agregar_unidad').show();
            },
            function (resp) { 
                //console.log(resp); 
            },
            "GET"
        );
    }
} 
function acept_unidades(){
    for(var i=0;i<array_unidades_candidatos.length;i++){
		if(array_unidades_candidatos[i].id_unidad>0){
			if(verificar_unidad_ya_agregada(array_unidades_candidatos[i].id_unidad)=='-1'){
				array_unidades.push(array_unidades_candidatos[i]);
			}
		}else{
			array_unidades.push(array_unidades_candidatos[i]);
		}
    }
    guardar_unidades_negocio();
    $('#modal_nueva_undiad').modal('hide');
} 
function guardar_unidades_negocio(){
	var id_reserva = $('#id_reserva_open').val();
    var datos = {};
        datos.id_reserva = id_reserva;
        datos.unidades = array_unidades;
        var api = new Api("detalle_reserva", "modificar");
        api.request(
            datos,
            function (resp) {
                if(resp.estado==1){
                    get_detalle_unidades_negocio();

                    for(var i=0;i<array_unidades.length;i++){
                        if(parseInt(array_unidades[i].id_unidad_mobysuite)>0){
                            var estado_preaprobado = $('#estado_preaprobado_hidden').val();
                            if(estado_preaprobado==3){
                                var text_estado = "PROMESADO";
                            }else{
                                var text_estado = "RESERVADO";
                            }
                            envio_mobysuite_cambio_estado(array_unidades[i].id_unidad_mobysuite, text_estado);
                        }
                    }

                }
            },
            function (resp) { 
                //console.log(resp); 
            },
            "POST"
        );
}
function edit_dscto(id_detalle_planta_negocio){
	var dcto = parseFloat($('#dcto_'+id_detalle_planta_negocio).val());
	var tipo = $('#dcto_'+id_detalle_planta_negocio).attr('data-tipo');
    if((tipo=='Departamento')||(tipo=='Local')){
        var dscto_promo = parseFloat($('#tota_dscto_aplicado_guardado_hidden').val());
        var dscto_max_proyecto = parseFloat($('#max_dcto_global_hidden').val());

        for(var i=0;i<array_unidades.length;i++){
            if(array_unidades[i].id_detalle_reserva==id_detalle_planta_negocio){
                array_unidades[i].descuento = dcto;
            }
        }
        guardar_unidades_negocio();
    }else{
        for(var i=0;i<array_unidades.length;i++){
            if(array_unidades[i].id_detalle_reserva==id_detalle_planta_negocio){
                array_unidades[i].descuento = dcto;
            }
        }
        guardar_unidades_negocio();
    }
}
function confirmar_eliminar(id, id_mobysuite){
    $('#btn_eliminar_res').attr('onclick','eliminar()');
    $('#id_eliminar').val(id);
    $('#id_eliminar_mobysuite').val(id_mobysuite);
    $('#modal-confirm').modal('show');
}
function eliminar(){
    $('#modal-confirm').modal('hide');
    var id = $('#id_eliminar').val();
    var id_mobysuite = $('#id_eliminar_mobysuite').val();
    var datos = {};
    datos.id = id;
    var api = new Api("detalle_reserva", "eliminar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                get_detalle_unidades_negocio();
                if(parseInt(id_mobysuite)>0){
                    envio_mobysuite_cambio_estado(id_mobysuite, 'DISPONIBLE');
                }
            }else{
                msg('Error, intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function guardar_pago(){
    var id_reserva = $('#id_reserva_open').val();
    var porc_pie    = $('#porc_pie').val();
    var cant_cuotas = $('#cant_cuotas').val();
    var num_cuotas_pie = $('#num_cuotas_pie').val();
    var promo = ($('#check_promo').prop('checked')) ? 1 : 0;

    var datos = {};
    datos.id = id_reserva;
    datos.porcentaje_pie_reserva = porc_pie;
    datos.cuotas_reserva = cant_cuotas;
    datos.cuotas_pie = num_cuotas_pie;
    datos.promo_reserva = promo;
    var api = new Api("reserva", "modificar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                msg('Guardado correctamente.','success');
            }else{
                msg('Error, intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function guardar_datos_adicionales(){
    var id_reserva      = $('#id_reserva_open').val();
    var nacionalidad    = $('#nacionalidad_extra').val();
    var profesion       = $('#profesion_extra').val();
    var estadocivil     = $('#estadocivil_extra').val();
    var domicilio       = $('#domicilio_extra').val();
    var regmatrimonial  = $('#regmatrimonial_extra').val();
    var nombreconyuge   = $('#nombreconyuge_extra').val();
    var rutconyuge      = $('#rutconyuge_extra').val();
    var telefonocasa    = $('#telefonocasa_extra').val();
    var telefonooficina = $('#telefonooficina_extra').val();
    var telefonocelular = $('#telefonocelular_extra').val();
    var tipocompra      = $('#tipocompra_extra').val();
    var banco           = $('#banco_extra').val();
    var politicamente   = $('#politicamente_extra').val();
    var fecha_promesa   = $('#fecha_promesa').val();

    var datos = {};
    datos.id = id_reserva;
    datos.nacionalidad_reserva = nacionalidad;
    datos.profesion_reserva = profesion;
    datos.estadocivil_reserva = estadocivil;
    datos.domicilio_reserva = domicilio;
    datos.regmatrimonial_reserva = regmatrimonial;
    datos.nombreconyuge_reserva = nombreconyuge;
    datos.rutconyuge_reserva = rutconyuge;
    datos.telefonocasa_reserva = telefonocasa;
    datos.telefonooficina_reserva = telefonooficina;
    datos.telefonocelular_reserva = telefonocelular;
    datos.tipocompra_reserva = tipocompra;
    datos.banco_reserva = banco;
    datos.politicamente_reserva = politicamente;
    datos.fecha_promesa_reserva = fecha_promesa;
    var api = new Api("reserva", "modificar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                msg('Guardado correctamente.','success');
            }else{
                msg('Error, intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function guardar_documento(){
	var id_reserva = $('#id_reserva_open').val();

	if(array_documentos.length==0){
        msg('Debe seleccionar un documento.','error');
		return;
	}

    var datos = {};
    datos.id_reserva = id_reserva;
    datos.documentos = array_documentos;
    var api = new Api("reserva_documento", "ingresar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                msg('Guardado correctamente.','success');
                get_documentos();
				cerrar_doc();
            }else{
                msg('Error, intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function get_documentos(){
    var id_reserva = $('#id_reserva_open').val();
    var datos = {};
    datos.id = id_reserva;
    var api = new Api("reserva_documento", "ver_registros");
    api.request(
        datos,
        function (resp) {
            if(resp.estado==1){
                var html='';
                if(resp.cantidad_registros==0){
                    html='<tr><td colspan="4" align="center">Sin documentos</td></tr>';
                }
                for(var i=0;i<resp.cantidad_registros;i++){
                    html+='<tr>'+
                            '<td>'+resp.registros[i].nombre_reserva_documento+'</td>'+
                            '<td>'+resp.registros[i].fecha_ingreso+'</td>'+
                            '<td align="center"><a class="btn btn-info btn-sm" href="documentos/'+resp.registros[i].documento_reserva_documento+'" download><i class="ri-download-2-line"></i></td>'+
                            '<td align="center"><button class="btn btn-danger btn-sm" onclick="confirmar_borrar_documento('+resp.registros[i].id_reserva_documento+')"><i class="ri-delete-bin-line"></i></td>'+
                        '</tr>';
                }
                $('#bodytable_documento').html(html);
            }else{
                //msg('Error, intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function confirmar_borrar_documento(id){
    $('#btn_eliminar_res').attr('onclick','borrar_documento()');
    $('#id_eliminar').val(id);
    $('#modal-confirm').modal('show');
}
function borrar_documento(){
    $('#modal-confirm').modal('hide');
    var id = $('#id_eliminar').val();
    var datos = {};
    datos.id = id;
    var api = new Api("reserva_documento", "eliminar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                get_documentos();
            }else{
                msg('Error, intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function cerrar_detalle_negocio(){
	$('#id_reserva_open').val('');
	$('#id_proyecto_hidden').val('');
	$('#id_usuario_asignado_hidden').val('');
	$('#estado_preaprobado_hidden').val('');
	$('#estado_reserva_hidden').val('');
	$('#valor_reserva_hidden').val('');
	$('#unidad_pago_hidden').val('');
	$('#total_uf_hidden').val('');
	$('#total_uf_principales_hidden').val('');
	$('#max_dcto_global_hidden').val('');
	$('#solo_entero_dcto_global_hidden').val('');
	cerrar_doc();
	$('.vista_detalle_negocio').animate({width:'0px'},100);
	$('.bg_detalle_negocio').fadeOut(200);
}
function open_nuevo_doc(){
	$('#nombre_documento').val('');
	array_documentos = [];
	Dropzone.forElement('.dropzone').removeAllFiles(true)
	$('#cont_new_doc').slideToggle('fast');
}
function cerrar_doc(){
	$('#cont_new_doc').slideUp('fast');
	$('#nombre_documento').val('');
	array_documentos = [];
	//Dropzone.forElement('#doc_upload').removeAllFiles(true)
}
function confirmar_anular(){
    $('#modal-anular').modal('show');
}
function anular(){
    $('#modal-anular').modal('hide');
    var id_reserva = $('#id_reserva_open').val();
    var datos = {};
    datos.id_reserva = id_reserva;
    var api = new Api("reserva", "anular");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                for(var i=0;i<array_unidades.length;i++){
                    if(parseInt(array_unidades[i].id_unidad_mobysuite)>0){
                        envio_mobysuite_cambio_estado(array_unidades[i].id_unidad_mobysuite, 'DISPONIBLE');
                    }
                }
                msg('Anulada correctamente.','success');
                cerrar_detalle_negocio();
                get_registros();
            }else{
                msg('Error, intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function open_cambio_estado(){
    var estado_reg = $('#estado_reserva_hidden').val();
    if((estado_reg==0) || (estado_reg==2)){
       var texto = '¿Desea confirmar la reserva?';
    }else{
       var texto = '¿Desea volver a pendiente la reserva?';
    }

    $('#texto_cambio_estado').html(texto);
    $('#modal-confirm-estado').modal('show');
}
function cambiar_estado_opened(){
	var id_reserva = $('#id_reserva_open').val();
	var nuevo_estado = $('#estado_reserva_cambio').val();
	var fecha_promesa = $('#fecha_promesa_estado').val();

    var datos = {};
    datos.id = id_reserva;
    datos.estado = nuevo_estado;
    datos.fecha_promesa = fecha_promesa;
    var api = new Api("reserva", "estado_admin");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                open_reserva(id_reserva);
                get_registros();

                for(var i=0;i<array_unidades.length;i++){
                    if(parseInt(array_unidades[i].id_unidad_mobysuite)>0){
                        if(nuevo_estado==3){
                            var text_estado = "PROMESADO";
                        }else{
                            var text_estado = "RESERVADO";
                        }
                        envio_mobysuite_cambio_estado(array_unidades[i].id_unidad_mobysuite, text_estado);
                    }
                }

                if(nuevo_estado==1){
                    enviar_aprobacion(id_reserva)
                }
            }else{
                msg('Error, intentelo nuevamente más tarde.','error');
            }
            $('#modal-confirm-estado').modal('hide');
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function enviar_preaprobacion(){
    $.ajax({
        type: 'POST',
        url: 'lib/email.php',
        data: {idfuncion:1},
        dataType: 'json',
        success: function(a){
            
        }
    });
}
function open_rechazo(){
    $('#comentario').val('');
    $('#modal-rechazo').modal('show');
}
function rechazar_reserva(){
    var id_reserva = $('#id_reserva_open').val();
    var comentario = $('#comentario').val();
    var datos = {};
    datos.id = id_reserva;
    datos.comentario = comentario;
    var api = new Api("reserva", "rechazar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                $('#modal-rechazo').modal('hide');
                cerrar_detalle_negocio();
                get_registros();
                enviar_rechazo(id_reserva);
                msg('Rechazado correctamente.','success');
            }else{
                msg('Error, intentelo nuevamente más tarde.','error');
            }
            $('#modal-confirm-estado').modal('hide');
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function exportar(){
	var id_proyecto = $('#id_proyecto').val();
	window.open("lib/exportar.php?excel=reservas&id_proyecto="+id_proyecto);
}
function enviar_aprobacion(id_reserva){
    $.ajax({
        type: 'POST',
        url: 'lib/email.php',
        data: {idfuncion:2, id_reserva:id_reserva},
        dataType: 'json',
        success: function(a){
            
        }
    });
}
function enviar_rechazo(id_reserva){
    $.ajax({
        type: 'POST',
        url: 'lib/email.php',
        data: {idfuncion:3, id_reserva:id_reserva},
        dataType: 'json',
        success: function(a){
            
        }
    });
}
function save_check_dscto24d(){
    var status = ($('#check_dscto24d').prop('checked')) ? 1 : 0;
    var id_reserva = $('#id_reserva_open').val();
    var datos = {};
    datos.id = id_reserva;
    datos.estado = status;
    var api = new Api("reserva", "dscto24d");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){

            }else{
                msg('Error, intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function save_check_arriendo(){
    var status = ($('#check_arriendo').prop('checked')) ? 1 : 0;
    var id_reserva = $('#id_reserva_open').val();
    var datos = {};
    datos.id = id_reserva;
    datos.estado = status;
    var api = new Api("reserva", "arriendo");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){

            }else{
                msg('Error, intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
</script>             