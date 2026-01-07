<?php include('header.php');?>
<link rel="stylesheet" href="assets/cdn/datatables/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="assets/cdn/datatables/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="assets/cdn/datatables/buttons.dataTables.min.css" />


<div id="modal-asignacion" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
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
                <button type="button" onclick="eliminar_asignacion()" class="btn btn-success waves-effect">Aceptar</button>
                <input type="hidden" name="" id="id_asignacion_unidad">
                <input type="hidden" name="" id="id_asignacion_usuario">
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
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
                <button type="button" onclick="eliminar()" class="btn btn-success waves-effect">Aceptar</button>
                <input type="hidden" name="" id="id_eliminar">
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="modal-broker" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Asignación Broker</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="select_broker" class="modal-body">
                <select id="sel_broker" class="form-control" data-choices data-choices-removeItem multiple></select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="asignar()" class="btn btn-success waves-effect">Aceptar</button>
                <input type="hidden" name="" id="id_eliminar">
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="modal-canalventa" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Asignación a canal de venta</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="select_canalventa" class="modal-body">
                <select id="sel_canalventa" class="form-control" data-choices data-choices-removeItem multiple></select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="asignar_canalventa()" class="btn btn-success waves-effect">Aceptar</button>
                <input type="hidden" name="" id="id_eliminar">
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="modal-precios" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Ajuste de precios</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <div class="mb-2">
                    <label class="control-label">Proyecto</label>
                    <select id="id_proyecto_precio" onchange="get_tipos();get_tipologias();get_orientacion()" class="form-select"></select>
                </div>

                <div class="mb-2">
                    <label class="control-label">Precio</label>
                    <select id="categoria_precios" class="form-select">
                        <!-- <option value="1">Precio Venta</option> -->
                        <option value="2">Precio Min. Broker</option>
                        <option value="3">Precio Lista</option>
                        <option value="4">Precio Min. Actual Inmobiliaria</option>
                        <option value="5">Precio Mínimo Original</option>
                    </select>
                </div>

                <div class="mb-2">
                    <label class="control-label">Tipo</label>
                    <select id="tipo_precio" class="form-select" onchange="get_tipologias()"></select>
                </div>

                <div class="mb-2">
                    <label class="control-label">Tipología</label>
                    <select id="tipologia_precio" class="form-select" onchange="get_orientacion()"></select>
                </div>

                <div class="mb-2">
                    <label class="control-label">Orientación</label>
                    <select id="orientacion_precio" class="form-select"></select>
                </div>

                <div class="mb-2">
                    <label class="control-label">Acción</label>
                    <div class="radio-list">
                        <label class="radio-inline"><input type="radio" class="radio_accion" name="optionsRadios1" value="1" checked=""> Aumentar </label>
                        <label class="radio-inline"><input type="radio" class="radio_accion" name="optionsRadios1" value="2"> Disminuir </label>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="control-label">Modalidad</label>
                    <div class="radio-list">
                        <label class="radio-inline"><input type="radio" class="radio_modalidad" name="optionsRadios2" value="1" checked=""> Porcentaje </label>
                        <label class="radio-inline"><input type="radio" class="radio_modalidad" name="optionsRadios2" value="2"> Cantidad </label>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="control-label">Cantidad</label>
                    <select id="cantidad_porcentaje_precio" class="form-select"></select>
                    <input id="cantidad_cantidad_precio" type="num" class="form-control" style="display:none"/>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="ajustar_precio()" class="btn btn-success waves-effect">Aceptar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="modal-confirm-desasignar" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Desasignar</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="select_desasignar" class="modal-body">
                    <select id="sel_desasignar" class="form-control" data-choices data-choices-removeItem multiple></select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="guardar_desasignar()" class="btn btn-success waves-effect">Aceptar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div id="modal-confirm-activar-sincro" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Activar Sincronización</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Desea activar?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="guardar_estado_sincro(0)" class="btn btn-success waves-effect">Aceptar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div id="modal-confirm-desactivar-sincro" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Desactivar Sincronización</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Desea desactivar?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="guardar_estado_sincro(1)" class="btn btn-success waves-effect">Aceptar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Unidades</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Inventario</a></li>
                            <li class="breadcrumb-item active">Unidades</li>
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
                        <div>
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
                                <div class="col-xxl-2 col-sm-4">
                                    <div>
                                        <select class="form-select" id="select_tipologias"></select>
                                    </div>
                                </div>
                                <div class="col-xxl-2 col-sm-4">
                                    <div>
                                        <select class="form-select" id="select_tipo">
                                            <option value="">Todos</option>
                                            <option value="Departamento">Departamento</option>
                                            <option value="Bodega">Bodega</option>
                                            <option value="Estacionamiento">Estacionamiento</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xxl-2 col-sm-4">
                                    <div>
                                        <select class="form-select" id="select_etapa"></select>
                                    </div>
                                </div>
                                <div class="col-xxl-2 col-sm-4">
                                    <div>
                                        <input type="text" class="form-control" id="buscador" placeholder="Buscar por ID o Nº de unidad">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <div class="card-title mb-3 mb-md-0 flex-grow-1"></div>
                            <div class="flex-shrink-0">
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="importar_precios" class="btn btn-secondary add-btn"><i class="ri-file-excel-2-line align-bottom me-1"></i> Importar precios</a>
                                    <a onclick="open_ajuste_precios()" class="btn btn-info add-btn"><i class="ri-price-tag-3-line align-bottom me-1"></i> Ajustar precios</a>
                                    <a href="nueva_unidad" class="btn btn-primary add-btn"><i class="ri-add-line align-bottom me-1"></i> Nueva unidad</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="container_table" class="card-body"></div>
                    <div class="card-footer"> 
                        <div class="row m-0">
                            <div class="col-auto d-flex align-items-center pe-0">
                                <i class="mdi mdi-arrow-up-left"></i>
                            </div>                            
                            <div class="col-auto mb-0 d-flex align-items-center">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" id="square-checkbox-all">
                                    <label class="form-check-label" for="square-checkbox-all">Seleccionar todos</label>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Opción</button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item cursor-pointer" onclick="open_asignar()"><i class="mdi mdi-check-circle-outline text-success"></i> Asignar a broker</a>
                                        <a class="dropdown-item cursor-pointer" onclick="open_asignar_canal_venta()"><i class="mdi mdi-check-circle-outline text-success"></i> Asignar a canal de venta</a>
                                        <a class="dropdown-item cursor-pointer" onclick="open_desasignar()"><i class="mdi mdi-close-circle-outline text-danger"></i> Desasignar</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item cursor-pointer" onclick="open_activar_sincro()"><i class="mdi mdi-check-circle-outline text-success"></i> Activar sincronización</a>
                                        <a class="dropdown-item cursor-pointer" onclick="open_desactivar_sincro()"><i class="mdi mdi-close-circle-outline text-danger"></i> Desactivar sincronización seleccionados</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
<script src="assets/cdn/datatables/pdfmake.min.js"></script>
<script src="assets/cdn/datatables/vfs_fonts.js"></script>
<script src="assets/cdn/datatables/jszip.min.js"></script>
<!-- <script src="assets/js/pages/datatables.init.js"></script> -->

<script>
$("#Inventario").addClass("show");
$("#menu_unidades").addClass("active");
$("#menu_Inventario").addClass("active");
$("#menu_Inventario").attr("aria-expanded", "true");    

var array_id_unidad = [];

function removeItemOnce(arr, value) {
    var index = arr.indexOf(value);
    if (index > -1) {
      arr.splice(index, 1);
    }
    return arr;
}
function aplicar_asignacion_check(){  
    $('.checks_asign').on('change', function(event){
        var id_tmp = event.target.id.split('-');
        var id_ = id_tmp[2];

        if(event.target.checked){
            if(array_id_unidad.includes(id_)==false){
                array_id_unidad.push(id_);                                
            }
        }else{
            array_id_unidad = removeItemOnce(array_id_unidad,id_);
        }
    });
}
function aplicar_asignacion_all(){
    $('#square-checkbox-all').on('change', function(event){
        if(event.target.checked){
            $('.checks_asign').prop("checked", true);
            $('.checks_asign').each(function( index ) {
                var id_tmp = this.id.split('-');
                var id_ = id_tmp[2];
                if(this.checked){
                    if(array_id_unidad.includes(id_)==false){
                        array_id_unidad.push(id_);                                
                    }
                }else{
                    array_id_unidad = removeItemOnce(array_id_unidad,id_);
                }
            });
        }else{
            $('.checks_asign').prop("checked", false);
            $('.checks_asign').each(function( index ) {
                var id_tmp = this.id.split('-');
                var id_ = id_tmp[2];
            
                if(this.checked){
                    if(array_id_unidad.includes(id_)==false){
                        array_id_unidad.push(id_);                                
                    }
                }else{
                    array_id_unidad = removeItemOnce(array_id_unidad,id_);
                }
            });
        }
        //$('.checks_asign').iCheck('update');
    });
}

$(document).ready(function(){

    $('.telefono_mask').mask('(+00) 0 0000 0000');
    $(".rut_mask").mask("00.000.000-h", { reverse: true, translation: { "h": { pattern: /[0-9|k]/, optional: false } } });

    $('#id_proyecto').change(function() {
        localStorage.setItem('id_proyecto', $('#id_proyecto').val());
        get_tipologias_unidades(); 
    });
    $('#id_empresa').change(function() {
        localStorage.setItem('id_empresa', $('#id_empresa').val());
        $('#id_empresa_activa').val($('#id_empresa option:selected').val());
        lista_proyecto('id_proyecto', 1);
        lista_proyecto('id_proyecto_precio', 0);
    });
    lista_empresa('id_empresa', 0);
    llenar_porcentaje();
    get_etapas();

    $('.radio_modalidad').change(function(){
        var checked = $('.radio_modalidad:checked').val();
        if(checked=='1'){
            $('#cantidad_cantidad_precio').hide();
            $('#cantidad_porcentaje_precio').show();
        }else{
            $('#cantidad_porcentaje_precio').hide();
            $('#cantidad_cantidad_precio').show();
        }
    });

    $('#buscador').change(function(){
        get_registros();
    });
    $('#select_tipo').change(function(){
        get_registros();
    });
    $('#select_etapa').change(function(){
        get_registros();
    });
    $('#select_tipologias').change(function(){
        get_registros();
    });
});
function open_desasignar(){
    if($('.checks_asign[type=checkbox]:checked').length>0){
        

        var datos = {};
        datos.unidades = array_id_unidad; 
        var api = new Api("unidad_asignada", "ver_asignaciones_desasignacion");
        api.request(
            datos,
            function (resp) {
                if(resp.estado==1){
                    if(resp.registros.length==0){
                        msg('No existen asignaciones para las unidades seleccionadas','error');
                    }else{
                        $('#select_desasignar').html('<select id="sel_desasignar" class="form-control" data-choices data-choices-removeItem multiple></select>');
                        var html = '';
                        for(var i=0;i<resp.registros.length;i++){
                            html+='<option value="'+resp.registros[i].id_usuario+'">'+resp.registros[i].usuario.nombre+' '+resp.registros[i].usuario.apellido_paterno+'</option>';
                        }
                        $('#sel_desasignar').html(html); 
                        init_choice_select();
                        $('#modal-confirm-desasignar').modal('show');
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

    }else{
        msg('Debe seleccionar alguna unidad.','error');
    } 
}
function guardar_desasignar(){
    var id_usuarios = $('#sel_desasignar').val();
    var datos = {};
    datos.unidades = array_id_unidad; 
    datos.usuarios = id_usuarios; 
    var api = new Api("unidad_asignada", "eliminar_masivo");
    api.request(
        datos,
        function (resp) {
            if(resp.estado==1){
                msg('Realizado correctamente.','success');
                get_registros();
                $('#modal-confirm-desasignar').modal('hide');  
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
function open_activar_sincro(){
    if($('.checks_asign[type=checkbox]:checked').length>0){
        $('#modal-confirm-activar-sincro').modal('show');
    }else{
        msg('Debe seleccionar alguna unidad.','error');
    } 
}
function open_desactivar_sincro(){
    if($('.checks_asign[type=checkbox]:checked').length>0){
        $('#modal-confirm-desactivar-sincro').modal('show');
    }else{
        msg('Debe seleccionar alguna unidad.','error');
    } 
}
function guardar_estado_sincro(estado){
    var datos = {};
    datos.unidades = array_id_unidad; 
    datos.estado = estado; 
    var api = new Api("unidad", "estadobloq_masivo");
    api.request(
        datos,
        function (resp) {
            if(resp.estado==1){
                msg('Realizado correctamente.','success');
                get_registros();
                $('#modal-confirm-activar-sincro').modal('hide');  
                $('#modal-confirm-desactivar-sincro').modal('hide');  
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
                lista_proyecto('id_proyecto_precio', 0);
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
    var id_proyecto = 0;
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
                for (var key in resp.registros) {
                    if (id_proyecto == 0 && key == 0) {
                        selected = 'selected';
                        id_proyecto_activo = resp.registros[key].id;
                        fecha_inicio = resp.registros[key].inicio_venta;
                    } else {
                        if (resp.registros[key].id == id_proyecto) {
                            selected = 'selected';
                            id_proyecto_activo = resp.registros[key].id;
                            fecha_inicio = resp.registros[key].inicio_venta;
                        } else{
                            if(localStorage.getItem('id_proyecto')==resp.registros[key].id){
                                selected = 'selected';
                                id_proyecto_activo = localStorage.getItem('id_proyecto');
                                fecha_inicio = resp.registros[key].inicio_venta;
                            }else{
                                selected = '';
                            }
                        }
                    }
                    $("#" + div).append(
                        '<option value="' + resp.registros[key].id + '" '+selected+'>' + resp.registros[key].nombre + "</option>"
                    );
                }
            } else {
                $("#" + div).html('');
            }
            if(traer_datos==1){
                // get_registros();
                get_tipologias_unidades();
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
function llenar_porcentaje(){
    var html='';
    for(var i=0;i<100;i++){
        html+='<option value="'+(i+1)+'">'+(i+1)+'%</option>';
    }
    $('#cantidad_porcentaje_precio').html(html);
}
function format_fecha(fecha){
    if(fecha==null){
        return '0000-00-00'
    }else{
        var f = fecha.split('-');
        return f[2]+'-'+f[1]+'-'+f[0];
    }
}
function number_format(num){
    return (new Intl.NumberFormat('de-DE').format(num));
}
function get_registros(){
    $('#container_table').html('');
    var datos = {};
    datos.id_proyecto = $('#id_proyecto').val();
    datos.tipo = $('#select_tipo').val();
    datos.buscador = $('#buscador').val();
    datos.estado_unidad = $('#select_etapa').val();
    datos.tipologia = $('#select_tipologias').val();
    var api = new Api("unidad", "ver_registros_admin");
    api.request(
        datos,
        function (resp) {
            var html = '<table class="tabla_datos table table-bordered dt-responsive nowrap table-striped align-middle size10" style="width:100%">'+
                            '<thead>'+
                                '<tr>'+
                                    '<th></th>'+
                                    '<th>ID</th>'+
                                    '<th>Unidad</th>'+
                                    '<th>Tipo</th>'+
                                    '<th>Tipología</th>'+
                                    '<th>Precios</th>'+
                                    '<th>Etapa</th>'+
                                    '<th>Piso</th>'+
                                    '<th>Orientación</th>'+
                                    '<th>Metraje</th>'+
                                    '<th>Fecha Reserva</th>'+
                                    '<th>Fecha Promesa</th>'+
                                    '<th>Fecha Escritura</th>'+
                                    '<th>Asignado</th>'+
                                    '<th>Sincro</th>'+
                                    '<th>Estado</th>'+
                                    '<th></th>'+
                                '</tr>'+
                            '</thead><tbody>';
            for(var i=0;i<resp.registros.length;i++){
                if(resp.registros[i].estado==1){
                    var check = 'checked';
                }else{
                    var check = '';
                }
                if(resp.registros[i].bloqueo_sincro==1){
                    var check2 = '';
                }else{
                    var check2 = 'checked';
                }

                var nombres_brokers_html = '<ul class="list-unstyled">';
                if(resp.registros[i].brokers){
                    resp.registros[i].brokers.forEach(e => {
                        nombres_brokers_html+='<li><span id="id_asignacion_'+resp.registros[i].id+'_'+e.id+'" class="badge bg-secondary">'+e.nombre+' '+e.apellido_paterno+' <i onclick="eliminar_asignacion_modal('+resp.registros[i].id+','+e.id+')" class="ri-close-line cursor-pointer ms-1"></i></span></li>';
                    });
                }
                nombres_brokers_html += '</ul>';
                html+='<tr>'+
                            '<td><center><input type="checkbox" class="check checks_asign" id="square-checkbox-'+resp.registros[i].id+'" data-checkbox="icheckbox_square-red"></center></td>'+
                            '<td>'+resp.registros[i].id+'</td>'+
                            '<td>'+resp.registros[i].numeto_depto+'</td>'+
                            '<td>'+resp.registros[i].tipo+'</td>'+
                            '<td>'+resp.registros[i].tipologia+'</td>'+
                            '<td>'+
                                '<ul class="list-unstyled m-0">'+
                                    '<li><b>Venta:</b> UF '+number_format(resp.registros[i].precio_uf,0,',','.')+'</li>'+
                                    '<li><b>Min. Broker:</b> UF '+number_format(resp.registros[i].precio_broker,0,',','.')+'</li>'+
                                    '<li><b>Lista:</b> UF '+number_format(resp.registros[i].precio_lista,0,',','.')+'</li>'+
                                    // '<li><b>Lista Original:</b> UF '+number_format(resp.registros[i].precio_lista_original,0,',','.')+'</li>'+
                                    '<li><b>Min. Actual Inmobiliario:</b> UF '+number_format(resp.registros[i].precio_minimo_inmobiliaria,0,',','.')+'</li>'+
                                    '<li><b>Min. Original:</b> UF '+number_format(resp.registros[i].precio_inmobiliaria,0,',','.')+'</li>'+
                                '</ul>'+
                            '</td>'+
                            '<td>'+resp.registros[i].estado_texto+'</td>'+
                            '<td>'+resp.registros[i].piso+'</td>'+
                            '<td>'+resp.registros[i].orientacion+'</td>'+
                            '<td>'+
                                '<ul class="list-unstyled m-0">'+
                                    '<li><b>Sup. interior:</b> '+resp.registros[i].sup_interio+'m<sup>2</sup></li>'+
                                    '<li><b>Sup. Terraza:</b> '+resp.registros[i].sup_terraza+'m<sup>2</sup></li>'+
                                    '<li><b>Sup. Jardin:</b> '+resp.registros[i].sup_jardin+'m<sup>2</sup></li>'+
                                    '<li><b>Sup. Azotea:</b> '+resp.registros[i].sup_azotea+'m<sup>2</sup></li>'+
                                    '<li><b>Sup. Útil:</b> '+resp.registros[i].sup_util+'m<sup>2</sup></li>'+
                                    '<li><b>Sup. Loggia:</b> '+resp.registros[i].sup_loggia+'m<sup>2</sup></li>'+
                                    '<li><b>Sup. Total:</b> '+resp.registros[i].sup_total+'m<sup>2</sup></li>'+
                                '</ul>'+
                            '</td>'+
                            '<td>'+format_fecha(resp.registros[i].fecha_reserva)+'</td>'+
                            '<td>'+format_fecha(resp.registros[i].fecha_promesa)+'</td>'+
                            '<td>'+format_fecha(resp.registros[i].fecha_escritura)+'</td>'+
                            '<td>'+nombres_brokers_html+'</td>'+
                            '<td data-order="'+resp.registros[i].bloqueo_sincro+'">'+
                                //<input id="estadobloq_'+resp.registros[i].id+'" onchange="cambio_bloqueo('+resp.registros[i].id+')" type="checkbox" class="js-switch" data-color="#99d683" data-secondary-color="#f96262" '+check2+'/>
                                '<div class="form-check form-switch form-switch-lg form-switch-success text-center ms-4">'+
                                    '<input class="form-check-input" type="checkbox" role="switch" onchange="cambio_bloqueo('+resp.registros[i].id+')" id="estadobloq_'+resp.registros[i].id+'" '+check2+'>'+
                                '</div>'+
                            '</td>'+
                            '<td data-order="'+resp.registros[i].estado+'">'+
                                //<input id="estado_'+resp.registros[i].id+'" onchange="cambio_estado('+resp.registros[i].id+')" type="checkbox" class="js-switch" data-color="#99d683" data-secondary-color="#f96262" '+check+'/>
                                '<div class="form-check form-switch form-switch-lg form-switch-success text-center ms-4">'+
                                    '<input class="form-check-input" type="checkbox" role="switch" onchange="cambio_estado('+resp.registros[i].id+')" id="estado_'+resp.registros[i].id+'" '+check+'>'+
                                '</div>'+
                            '</td>'+
                            '<td class="text-center">'+
                                '<ul class="list-unstyled m-0">'+
                                    '<li class="mb-1"><button onclick="editar('+resp.registros[i].id+')" type="button" class="btn btn-sm btn-primary rounded-pill waves-effect waves-light"><i class="ri-pencil-fill"></i></button></li>'+
                                    '<li><button onclick="confirmar_eliminar('+resp.registros[i].id+')" type="button" class="btn btn-sm btn-danger rounded-pill waves-effect waves-light"><i class="ri-delete-bin-line"></i></button></li>'+
                                '</ul>'+    
                            '</td>'+
                        '</tr>';
            }
            html+='</tbody></table>';
            $('#container_table').html(html);
            //icheckfirstinit();
            aplicar_asignacion_check();
            aplicar_asignacion_all();

           
            
            $('.tabla_datos').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json"
                },
                dom: 'Blrtip',
                responsive: false,
                layout: {
                    topStart: {
                        buttons: ['pageLength']
                    }
                },
                buttons: [
                    'copy', 'csv', 'excel', 'print'
                ],
                order: [[1, 'desc']]
            });
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function eliminar_asignacion_modal(id_unidad,id_usuario){
    $('#id_asignacion_unidad').val(id_unidad);
    $('#id_asignacion_usuario').val(id_usuario);
    $('#modal-asignacion').modal('show');
}
function eliminar_asignacion(){
    $('#modal-asignacion').modal('hide');

    var id_unidad = $('#id_asignacion_unidad').val();
    var id_usuario = $('#id_asignacion_usuario').val();
    var datos = {};
    datos.id_unidad = id_unidad;
    datos.id_usuario = id_usuario;
    var api = new Api("unidad_asignada", "eliminar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                $('#id_asignacion_'+id_unidad+'_'+id_usuario).remove();
                msg('Asignacion Actualizada.','success');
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
function confirmar_eliminar(id){
    $('#id_eliminar').val(id);
    $('#modal-confirm').modal('show');
}
function eliminar(){
    $('#modal-confirm').modal('hide');
    var id = $('#id_eliminar').val();
    var datos = {};
    datos.id = id;
    var api = new Api("unidad", "eliminar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                msg('Registro eliminado.','success');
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
function cambio_estado(id){
    if($('#estado_'+id).is(':checked')){
        var nuevo_estado = 1;
    }else{
        var nuevo_estado = 0;
    }
    var datos = {};
    datos.id = id;
    datos.estado = nuevo_estado;
    var api = new Api("unidad", "estado");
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
function cambio_bloqueo(id){
    if($('#estadobloq_'+id).is(':checked')){
        var nuevo_estado = 0;
    }else{
        var nuevo_estado = 1;
    }
    var datos = {};
    datos.id = id;
    datos.estado = nuevo_estado;
    var api = new Api("unidad", "estadobloq");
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
function editar(id){
    // vista_editar('editar_unidad',id);
    top.location.href="editar_unidad?id="+id;
}
function open_asignar(){
    if($('.checks_asign[type=checkbox]:checked').length>0){
        var datos = {};
        datos.id_tipo_usuario = 3;
        datos.estado = 1;
        var api = new Api("broker", "ver_registros");
        api.request(
            datos,
            function (resp) {
                $('#select_broker').html('<select id="sel_broker" class="form-control" data-choices data-choices-removeItem multiple></select>');
                var html = '';
                for(var i=0;i<resp.registros.length;i++){
                    html+='<option value="'+resp.registros[i].id+'">'+resp.registros[i].nombre+' '+resp.registros[i].apellido_paterno+'</option>';
                }
                $('#sel_broker').html(html);
                init_choice_select();
                $('#modal-broker').modal('show');
            },
            function (resp) { 
                //console.log(resp); 
            },
            "GET"
        );
    }else{
        msg('Debe seleccionar alguna unidad.','error');
    }
}
function open_asignar_canal_venta(){
    if($('.checks_asign[type=checkbox]:checked').length>0){
        var datos = {};
        datos.id_tipo_usuario = 2;
        datos.estado = 1;
        var api = new Api("broker", "ver_registros");
        api.request(
            datos,
            function (resp) {
                $('#select_canalventa').html('<select id="sel_canalventa" class="form-control" data-choices data-choices-removeItem multiple></select>');
                var html = '';
                for(var i=0;i<resp.registros.length;i++){
                    html+='<option value="'+resp.registros[i].id+'">'+resp.registros[i].nombre+' '+resp.registros[i].apellido_paterno+'</option>';
                }
                $('#sel_canalventa').html(html);
                init_choice_select();
                $('#modal-canalventa').modal('show');
            },
            function (resp) { 
                //console.log(resp); 
            },
            "GET"
        );
    }else{
        msg('Debe seleccionar alguna unidad.','error');
    }
}
function asignar(){
    var id_broker = $('#sel_broker').val();
    var datos = {};
    datos.id_broker = id_broker; 
    datos.unidades = array_id_unidad; 
    var api = new Api("unidad_asignada", "asignar_broker");
    api.request(
        datos,
        function (resp) {
            msg('Asignados correctamente.','success');
            //$('#sel_broker').select2();
            $("#sel_broker").val(null).trigger("change"); 
            $('.checks_asign').prop("checked", false);
            //$('.checks_asign').iCheck('update');
            global_choice.removeActiveItems();

            $('#square-checkbox-all').prop("checked", false);
            //$('#square-checkbox-all').iCheck('update');
            array_id_unidad = [];
        
            get_registros();
            $('#modal-broker').modal('hide');            
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function asignar_canalventa(){
    var id_broker = $('#sel_canalventa').val();
    var datos = {};
    datos.id_broker = id_broker; 
    datos.unidades = array_id_unidad; 
    var api = new Api("unidad_asignada", "asignar_broker");
    api.request(
        datos,
        function (resp) {
            msg('Asignados correctamente.','success');
            $("#sel_canalventa").val(null).trigger("change"); 
            $('.checks_asign').prop("checked", false);
            global_choice.removeActiveItems();

            $('#square-checkbox-all').prop("checked", false);
            array_id_unidad = [];
        
            get_registros();
            $('#modal-canalventa').modal('hide');            
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
function open_ajuste_precios(){
    $('#modal-precios').modal('show');
    get_tipos();
}
function get_tipos(){
    var id_proyecto = $('#id_proyecto_precio').val();
    var datos = {};
    datos.id_proyecto = id_proyecto;
    var api = new Api("unidad", "ver_tipos");
    api.request(
        datos,
        function (resp) {
            //$('#nombre').val(resp.registros[0].nombre_broker);
            var html = '';
            for(var i=0;i<resp.registros.length;i++){
                html+='<option value="'+resp.registros[i].tipo+'">'+resp.registros[i].tipo+'</option>';
            }
            $('#tipo_precio').html(html); 
            get_tipologias();
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function get_tipologias(){
    var id_proyecto = $('#id_proyecto_precio').val();
    var tipo_precio = $('#tipo_precio').val();
    var datos = {};
    datos.id_proyecto = id_proyecto;
    datos.tipo = tipo_precio;
    var api = new Api("unidad", "ver_tipologias");
    api.request(
        datos,
        function (resp) {
            //$('#nombre').val(resp.registros[0].nombre_broker);
            var html = '<option value="">Todas las tipologías</option>';
            if(resp.estado==1){
                for(var i=0;i<resp.registros.length;i++){
                    html+='<option value="'+resp.registros[i].tipologia+'">'+resp.registros[i].tipologia+'</option>';
                }
            }
            $('#tipologia_precio').html(html);
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function get_tipologias_unidades(){
    var id_proyecto = $('#id_proyecto').val();
    var datos = {};
    datos.id_proyecto = id_proyecto;
    var api = new Api("unidad", "ver_tipologias");
    api.request(
        datos,
        function (resp) {
            //$('#nombre').val(resp.registros[0].nombre_broker);
            var html = '<option value="">Todas las tipologías</option>';
            if(resp.estado==1){
                for(var i=0;i<resp.registros.length;i++){
                    html+='<option value="'+resp.registros[i].tipologia+'">'+resp.registros[i].tipologia+'</option>';
                }
            }
            $('#select_tipologias').html(html);
            get_registros();
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function get_orientacion(){
    var id_proyecto = $('#id_proyecto_precio').val();
    var tipologia = $('#tipologia_precio').val();
    var tipo_precio = $('#tipo_precio').val();
    var datos = {};
    datos.id_proyecto = id_proyecto;
    datos.tipologia = tipologia;
    datos.tipo = tipo_precio;
    var api = new Api("unidad", "ver_orientaciones");
    api.request(
        datos,
        function (resp) {
            //$('#nombre').val(resp.registros[0].nombre_broker);
            var html = '<option value="">Todas las orientaciones</option>';
            if(resp.estado==1){
                for(var i=0;i<resp.registros.length;i++){
                    html+='<option value="'+resp.registros[i].orientacion+'">'+resp.registros[i].orientacion+'</option>';
                }
            }
            $('#orientacion_precio').html(html); 
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function ajustar_precio(){
    var id_proyecto = $('#id_proyecto_precio').val();
    var categoria_precios = $('#categoria_precios').val();
    var tipo_precio = $('#tipo_precio').val();
    var tipologia = $('#tipologia_precio').val();
    var orientacion = $('#orientacion_precio').val();
    var radio_accion = $('.radio_accion:checked').val();
    var radio_modalidad = $('.radio_modalidad:checked').val();
    if(radio_modalidad=='1'){
        var cantidad = $('#cantidad_porcentaje_precio').val();
    }else{
        var cantidad = $('#cantidad_cantidad_precio').val();
    }

    if(cantidad==''){
        msg('Debe ingresar la cantidad.','error');
        return;
    }


    var datos = {};
    datos.id_proyecto = id_proyecto;
    datos.categoria_precios = categoria_precios;
    datos.tipo_precio = tipo_precio;
    datos.tipologia = tipologia;
    datos.orientacion = orientacion;
    datos.radio_accion = radio_accion;
    datos.radio_modalidad = radio_modalidad;
    datos.cantidad = cantidad;
    var api = new Api("unidad", "ajustar_precio");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                msg('Precios cambiados.','success');
                get_registros();
                $('#modal-precios').modal('hide');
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
function get_etapas(){
    var datos = {};
    datos.estado = 1;
    var api = new Api("estado_unidad", "ver_registros");
    api.request(
        datos,
        function (resp) {
            var html = '<option value="">Todas las etapas</option>';
            if(resp.estado==1){
                for(var i=0;i<resp.registros.length;i++){
                    html+='<option value="'+resp.registros[i].id+'">'+resp.registros[i].nombre+'</option>';
                }
            }
            $('#select_etapa').html(html);
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
</script>             