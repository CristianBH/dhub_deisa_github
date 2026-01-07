<?php include('header.php');?>
<link rel="stylesheet" href="assets/cdn/datatables/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="assets/cdn/datatables/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="assets/cdn/datatables/buttons.dataTables.min.css" />

<div id="modal-confirm" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Eliminar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">¿Desea eliminar el registro?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="eliminar()" class="btn btn-success">Aceptar</button>
                <input type="hidden" name="" id="id_eliminar">
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="modal-ingresar" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="titulo_ingresar_editar" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titulo_ingresar_editar">Nueva promoción</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row gy-4">
                    <div class="col-12">
                        <div>
                            <label for="nombre_promocion" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre_promocion">
                        </div>
                    </div>
                    <div class="col-8">
                        <div>
                            <label for="descuento_promocion" class="form-label">Costo</label>
                            <input type="number" class="form-control" id="descuento_promocion">
                        </div>
                    </div>
                    <div class="col-4">
                        <div>
                            <label for="modo_dscto_promocion" class="form-label">Modo</label>
                            <select class="form-select" id="modo_dscto_promocion">
                                <option value="%">%</option>
                                <option value="UF">UF</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <div>
                            <label for="proyecto_promocion" class="form-label">Proyecto</label>
                            <div class="contenedor_multisel"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="btn_guardar" onclick="guardar_promocion()" class="btn btn-success waves-effect">Aceptar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="modal-editar" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="titulo_editar_editar" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titulo_editar_editar">Editar promoción</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row gy-4">
                    <div class="col-12">
                        <div>
                            <label for="nombre_promocion_edit" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre_promocion_edit">
                        </div>
                    </div>
                    <div class="col-8">
                        <div>
                            <label for="descuento_promocion_edit" class="form-label">Costo</label>
                            <input type="number" class="form-control" id="descuento_promocion_edit">
                        </div>
                    </div>
                    <div class="col-4">
                        <div>
                            <label for="modo_dscto_promocion_edit" class="form-label">Modo</label>
                            <select class="form-select" id="modo_dscto_promocion_edit">
                                <option value="%">%</option>
                                <option value="UF">UF</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <div>
                            <label for="proyecto_promocion" class="form-label">Proyecto</label>
                            <select type="num" class="form-select" id="proyecto_promocion_edit"></select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="btn_guardar" onclick="guardar_promocion_edit()" class="btn btn-success waves-effect">Aceptar</button>
                <input type="hidden" name="" id="id_promocion_hidden">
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
                    <h4 class="mb-sm-0">Promociones</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Bróker</a></li>
                            <li class="breadcrumb-item active">Promociones</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1"></h5>
                            <div class="flex-shrink-0">
                                <div class="d-flex gap-1 flex-wrap">
                                    <button onclick="open_popup_promocion()" class="btn btn-primary add-btn"><i class="ri-add-line align-bottom me-1"></i> Nueva promoción</button>
                                </div>
                            </div>
                        </div>
                    </div>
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

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/js/bootstrap.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.15/dist/js/bootstrap-select.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.15/dist/css/bootstrap-select.min.css">

<script>
$("#Broker").addClass("show");
$("#menu_promociones").addClass("active");
$("#menu_Broker").addClass("active");
$("#menu_Broker").attr("aria-expanded", "true");    

$(document).ready(function(){
    get_promociones();
    lista_proyecto_unico();
});

function lista_proyecto() {
    $('.contenedor_multisel').html('');
    var id_empresa = $('#empresa_promocion').val();
    var api = new Api('proyecto', 'ver_registros');

    var datos = {};
    datos.estado = 1;
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                var empresas = [];
                var html = '<option value="0">Todos</option>';
                for (var key in resp.registros) {

                    if($.inArray(resp.registros[key].id_empresa, empresas)==-1){
                        empresas.push(resp.registros[key].id_empresa);

                        if(key==0){
                            html+='<optgroup label="'+resp.registros[key].empresa.nombre+'">';
                        }else{
                            html+='</optgroup>';
                            html+='<optgroup label="'+resp.registros[key].empresa.nombre+'">';
                        }
                    }
                    html+='<option value="' + resp.registros[key].id + '">' + resp.registros[key].nombre + '</option>';
                }
                html+='</optgroup>';
                $('.contenedor_multisel').html('<select class="selectpicker_empresa" id="proyecto_promocion" multiple data-style="form-control">'+html+'</select>');

                $('.selectpicker_empresa').selectpicker({
                    noneSelectedText:'Nada seleccionado'
                });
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
function lista_proyecto_unico() {
    $('#proyecto_promocion_edit').html('');
    var id_empresa = $('#empresa_promocion').val();
    var api = new Api('proyecto', 'ver_registros');

    var datos = {};
    datos.estado = 1;
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                var empresas = [];
                var html = '<option value="0">Todos</option>';
                for (var key in resp.registros) {

                    if($.inArray(resp.registros[key].id_empresa, empresas)==-1){
                        empresas.push(resp.registros[key].id_empresa);

                        if(key==0){
                            html+='<optgroup label="'+resp.registros[key].empresa.nombre+'">';
                        }else{
                            html+='</optgroup>';
                            html+='<optgroup label="'+resp.registros[key].empresa.nombre+'">';
                        }
                    }
                    html+='<option value="' + resp.registros[key].id + '">' + resp.registros[key].nombre + '</option>';
                }
                html+='</optgroup>';
                $('#proyecto_promocion_edit').html(html);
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
function open_popup_promocion(id=0){
    if(id==0){
        lista_proyecto();
        // $('#titulo_ingresar_editar').html('Nueva promoción');
        // $('#id_promocion_hidden').val('');
        $('#nombre_promocion').val('');
        $('#descuento_promocion').val('');
        $('#modo_dscto_promocion').val('%');
        //$('#proyecto_promocion').val(0);
        $('#btn_guardar').attr('onclick','guardar_promocion()');
        $('#modal-ingresar').modal('show');
    }else{
        // $('#titulo_ingresar_editar').html('Editar promoción ID: '+id);
        $('#btn_guardar').attr('onclick','guardar_promocion_edit()');
        get_info_promocion(id);
        $('#modal-editar').modal('show');
    }

}
function get_promociones(){
    var datos = {};
    var api = new Api("promocion", "ver_registros");
    api.request(
        datos,
        function (resp) {
            var html = '<table class="tabla_datos table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">'+
                            '<thead>'+
                                '<tr>'+
                                    '<th>ID</th>'+
                                    '<th>Nombre</th>'+
                                    '<th>Costo</th>'+
                                    '<th>Modo</th>'+
                                    '<th>Proyecto</th>'+
                                    '<th width="90">Estado</th>'+
                                    '<th></th>'+
                                '</tr>'+
                            '</thead><tbody>';
            for(var i=0;i<resp.registros.length;i++){
                if(resp.registros[i].estado==1){
                    var check = 'checked';
                }else{
                    var check = '';
                }
                if(resp.registros[i].id_proyecto==0){
                    var nombre_proyecto = 'Todos';
                }else{
                    var nombre_proyecto = resp.registros[i].proyecto.nombre;
                }
                html+='<tr>'+
                            '<td>'+resp.registros[i].id_promocion+'</td>'+
                            '<td>'+resp.registros[i].nombre_promocion+'</td>'+
                            '<td>'+resp.registros[i].porcentaje_dscto_promocion+'</td>'+
                            '<td>'+resp.registros[i].modo_dscto_promocion+'</td>'+
                            '<td>'+nombre_proyecto+'</td>'+
                            '<td data-order="'+resp.registros[i].estado+'">'+
                                '<div class="form-check form-switch form-switch-lg form-switch-success text-center ms-4">'+
                                    '<input class="form-check-input" type="checkbox" role="switch" onchange="cambio_estado('+resp.registros[i].id_promocion+')" id="estado_'+resp.registros[i].id_promocion+'" '+check+'>'+
                                '</div>'+
                            '</td>'+
                            '<td class="text-nowrap text-center">'+
                                '<button onclick="open_popup_promocion('+resp.registros[i].id_promocion+')" type="button" class="btn btn-sm btn-primary rounded-pill waves-effect waves-light"><i class="ri-pencil-fill"></i></button>'+
                                '<button onclick="confirmar_eliminar('+resp.registros[i].id_promocion+')" type="button" class="btn btn-sm btn-danger rounded-pill waves-effect waves-light ms-1"><i class="ri-delete-bin-line"></i></button>'+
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
function guardar_promocion(){
    var nombre = $('#nombre_promocion').val();
    var descuento = $('#descuento_promocion').val();
    var modo = $('#modo_dscto_promocion').val();
    var id_proyecto = $('#proyecto_promocion').val();

    if(nombre==''){
        $('#nombre_promocion').focus();
        msg('Debe ingresar el nombre.','error');
        return;
    }
    if(descuento==''){
        $('#descuento_promocion').focus();
        msg('Debe ingresar un descuento.','error');
        return;
    }

    var datos = {};
    datos.nombre = nombre;
    datos.descuento = descuento;
    datos.modo = modo;
    datos.id_proyecto = id_proyecto;
    var api = new Api("promocion", "ingresar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                $('#id_promocion_hidden').val('');
                $('#nombre_promocion').val('');
                $('#descuento_promocion').val('');
                $('#modo_dscto_promocion').val('%');
                $('#proyecto_promocion').val(0);
                $('#modal-ingresar').modal('hide');
                msg('Ingresado correctamente.','success');
                get_promociones();
            }else{
                msg('Intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) {
            //console.log(resp);
        },
        "POST"
    );
}
function get_info_promocion(id){
    var datos = {};
    datos.id=id;
    var api = new Api("promocion", "ver_registro");
    api.request(
        datos,
        function (resp) {
            $('#id_promocion_hidden').val(resp.registros.id_promocion);
            $('#nombre_promocion_edit').val(resp.registros.nombre_promocion);
            $('#descuento_promocion_edit').val(resp.registros.porcentaje_dscto_promocion);
            $('#modo_dscto_promocion_edit').val(resp.registros.modo_dscto_promocion);
            $('#proyecto_promocion_edit').val(resp.registros.id_proyecto);
        },
        function (resp) {
            //console.log(resp);
        },
        "GET"
    );
}
function guardar_promocion_edit(){
    var id_promocion = $('#id_promocion_hidden').val();
    var nombre = $('#nombre_promocion_edit').val();
    var descuento = $('#descuento_promocion_edit').val();
    var modo = $('#modo_dscto_promocion_edit').val();
    var id_proyecto = $('#proyecto_promocion_edit').val();

    if(nombre==''){
        $('#nombre_promocion_edit').focus();
        msg('Debe ingresar el nombre.','error');
        return;
    }
    if(descuento==''){
        $('#descuento_promocion_edit').focus();
        msg('Debe ingresar un descuento.','error');
        return;
    }

    var datos = {};
    datos.id = id_promocion;
    datos.nombre = nombre;
    datos.descuento = descuento;
    datos.modo = modo;
    datos.id_proyecto = id_proyecto;
    var api = new Api("promocion", "modificar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                $('#id_promocion_hidden').val('');
                $('#nombre_promocion_edit').val('');
                $('#descuento_promocion_edit').val('');
                $('#modo_dscto_promocion_edit').val('%');
                $('#proyecto_promocion_edit').val(0);
                $('#modal-editar').modal('hide');
                msg('Editado correctamente.','success');
                get_promociones();
            }else{
                msg('Intentelo nuevamente más tarde.','error');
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
    var api = new Api("promocion", "estado");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                msg('Cambiado correctamente.','success');
                //vista('vista_broker');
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
    var api = new Api("promocion", "eliminar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                get_promociones();
            }else{
                msg('Intentelo nuevamente más tarde.','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
</script>            