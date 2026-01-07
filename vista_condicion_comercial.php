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
                <h5 class="modal-title" id="titulo_ingresar_editar">Nueva condición comercial</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row gy-4">
                    <div class="col-12">
                        <div>
                            <label for="nombre_condicion_comercial" class="form-label">Nombre*</label>
                            <input type="text" class="form-control" id="nombre_condicion_comercial">
                        </div>
                    </div>
                    <div class="col-12">
                        <div>
                            <label for="documento_condicion_comercial" class="form-label">Documento</label>
                            <input type="file" class="form-control" id="documento_condicion_comercial" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        </div>
                    </div>

                    <div class="col-12">
                        <div>
                            <label for="id_proyecto" class="form-label">Proyecto*</label>
                            <div class="contenedor_multisel"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="btn_guardar" onclick="guardar_condicion_comercial()" class="btn btn-success waves-effect">Aceptar</button>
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
                <h5 class="modal-title" id="titulo_editar_editar">Editar condición comercial</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row gy-4">
                    <div class="col-12">
                        <div>
                            <label for="nombre_condicion_comercial_edit" class="form-label">Nombre*</label>
                            <input type="text" class="form-control" id="nombre_condicion_comercial_edit">
                        </div>
                    </div>
                    <div class="col-12">
                        <div>
                            <label for="documento_condicion_comercial_edit" class="form-label">Documento</label>
                            <input type="file" class="form-control" id="documento_condicion_comercial_edit" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <small id="current_file_edit" class="form-text text-muted"></small>
                        </div>
                    </div>

                    <div class="col-12">
                        <div>
                            <label for="id_proyecto_edit" class="form-label">Proyecto*</label>
                            <select type="num" class="form-select" id="id_proyecto_edit"></select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="btn_guardar" onclick="guardar_condicion_comercial_edit()" class="btn btn-success waves-effect">Aceptar</button>
                <input type="hidden" name="" id="id_condicion_comercial_hidden">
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
                    <h4 class="mb-sm-0">Condiciones comerciales</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Proyecto</a></li>
                            <li class="breadcrumb-item active">Condiciones comerciales</li>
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
                                    <button onclick="open_popup_condicion_comercial()" class="btn btn-primary add-btn"><i class="ri-add-line align-bottom me-1"></i> Nueva condición comercial</button>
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
$("#menu_condicion_comercial").addClass("active");
$("#menu_Broker").addClass("active");
$("#menu_Broker").attr("aria-expanded", "true");

$(document).ready(function(){
    get_condiciones_comerciales();
    lista_proyecto_unico();
});

function lista_proyecto() {
    $('.contenedor_multisel').html('');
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
                $('.contenedor_multisel').html('<select class="selectpicker_empresa" id="id_proyecto" multiple data-style="form-control">'+html+'</select>');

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
    $('#id_proyecto_edit').html('');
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
                $('#id_proyecto_edit').html(html);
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
function open_popup_condicion_comercial(id=0){
    if(id==0){
        lista_proyecto();
        $('#titulo_ingresar_editar').html('Nueva condición comercial');
        $('#id_condicion_comercial_hidden').val('');
        $('#nombre_condicion_comercial').val('');
        $('#documento_condicion_comercial').replaceWith($('#documento_condicion_comercial').clone());
        //$('#id_proyecto').val(0);
        $('#btn_guardar').attr('onclick','guardar_condicion_comercial()');
        $('#modal-ingresar').modal('show');
    }else{
        $('#titulo_editar_editar').html('Editar condición comercial ID: '+id);
        $('#btn_guardar').attr('onclick','guardar_condicion_comercial_edit()');
        get_info_condicion_comercial(id);
        $('#modal-editar').modal('show');
    }

}
function get_condiciones_comerciales(){
    var datos = {};
    var api = new Api("condicion_comercial", "ver_registros");
    api.request(
        datos,
        function (resp) {
            var html = '<table class="tabla_datos table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">'+
                            '<thead>'+
                                '<tr>'+
                                    '<th>ID</th>'+
                                    '<th>Nombre</th>'+
                                    '<th>Documento</th>'+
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
                var documento = resp.registros[i].documento_condicion_comercial ? '<a href="' + resp.registros[i].documento_condicion_comercial + '" target="_blank">Ver documento</a>' : '';
                html+='<tr>'+
                            '<td>'+resp.registros[i].id_condicion_comercial+'</td>'+
                            '<td>'+resp.registros[i].nombre_condicion_comercial+'</td>'+
                            '<td title="'+resp.registros[i].documento_condicion_comercial+'">'+documento+'</td>'+
                            '<td>'+nombre_proyecto+'</td>'+
                            '<td data-order="'+resp.registros[i].estado+'">'+
                                '<div class="form-check form-switch form-switch-lg form-switch-success text-center ms-4">'+
                                    '<input class="form-check-input" type="checkbox" role="switch" onchange="cambio_estado('+resp.registros[i].id_condicion_comercial+')" id="estado_'+resp.registros[i].id_condicion_comercial+'" '+check+'>'+
                                '</div>'+
                            '</td>'+
                            '<td class="text-nowrap text-center">'+
                                '<button onclick="open_popup_condicion_comercial('+resp.registros[i].id_condicion_comercial+')" type="button" class="btn btn-sm btn-primary rounded-pill waves-effect waves-light"><i class="ri-pencil-fill"></i></button>'+
                                '<button onclick="confirmar_eliminar('+resp.registros[i].id_condicion_comercial+')" type="button" class="btn btn-sm btn-danger rounded-pill waves-effect waves-light ms-1"><i class="ri-delete-bin-line"></i></button>'+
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
function guardar_condicion_comercial(){
    var nombre = $('#nombre_condicion_comercial').val();
    var documento = $('#documento_condicion_comercial')[0].files[0];
    var id_proyecto = $('#id_proyecto').val();

    if(nombre==''){
        $('#nombre_condicion_comercial').focus();
        msg('Debe ingresar el nombre.','error');
        return;
    }
    if(!id_proyecto || id_proyecto.length == 0){
        $('#id_proyecto').focus();
        msg('Debe seleccionar al menos un proyecto.','error');
        return;
    }

    var formData = new FormData();
    formData.append('nombre_condicion_comercial', nombre);
    if(documento){
        formData.append('documento_condicion_comercial', documento);
    }
    formData.append('id_proyecto', JSON.stringify(id_proyecto));

    $.ajax({
        url: 'API/condicion_comercial/ingresar',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(resp) {
            if(resp.estado == 1){
                $('#id_condicion_comercial_hidden').val('');
                $('#nombre_condicion_comercial').val('');
                $('#documento_condicion_comercial').val('');
                $('#id_proyecto').selectpicker('val', []);
                $('#modal-ingresar').modal('hide');
                msg('Ingresado correctamente.','success');
                get_condiciones_comerciales();
            }else{
                msg(resp.msg || 'Intentelo nuevamente más tarde.','error');
            }
        },
        error: function(resp) {
            console.log(resp);
            msg('Error en la solicitud.','error');
        }
    });
}
function get_info_condicion_comercial(id){
    var datos = {};
    datos.id=id;
    var api = new Api("condicion_comercial", "ver_registro");
    api.request(
        datos,
        function (resp) {
            $('#id_condicion_comercial_hidden').val(resp.registros.id_condicion_comercial);
            $('#nombre_condicion_comercial_edit').val(resp.registros.nombre_condicion_comercial);
            $('#current_file_edit').html(resp.registros.documento_condicion_comercial ? 'Archivo actual: <a href="' + resp.registros.documento_condicion_comercial + '" target="_blank">Ver documento</a>' : 'No hay archivo');
            $('#id_proyecto_edit').val(resp.registros.id_proyecto);
        },
        function (resp) {
            //console.log(resp);
        },
        "GET"
    );
}
function guardar_condicion_comercial_edit(){
    var id_condicion_comercial = $('#id_condicion_comercial_hidden').val();
    var nombre = $('#nombre_condicion_comercial_edit').val();
    var documento = $('#documento_condicion_comercial_edit')[0].files[0];
    var id_proyecto = $('#id_proyecto_edit').val();

    if(nombre==''){
        $('#nombre_condicion_comercial_edit').focus();
        msg('Debe ingresar el nombre.','error');
        return;
    }

    var formData = new FormData();
    formData.append('id', id_condicion_comercial);
    formData.append('nombre_condicion_comercial', nombre);
    if(documento){
        formData.append('documento_condicion_comercial', documento);
    }
    formData.append('id_proyecto', id_proyecto);

    $.ajax({
        url: 'API/condicion_comercial/modificar',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(resp) {
            if(resp.estado == 1){
                $('#id_condicion_comercial_hidden').val('');
                $('#nombre_condicion_comercial_edit').val('');
                $('#documento_condicion_comercial_edit').replaceWith($('#documento_condicion_comercial_edit').clone());
                $('#id_proyecto_edit').val(0);
                $('#modal-editar').modal('hide');
                msg('Editado correctamente.','success');
                get_condiciones_comerciales();
            }else{
                msg(resp.msg || 'Intentelo nuevamente más tarde.','error');
            }
        },
        error: function(resp) {
            console.log(resp);
            msg('Error en la solicitud.','error');
        }
    });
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
    var api = new Api("condicion_comercial", "estado");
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
    var api = new Api("condicion_comercial", "eliminar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                get_condiciones_comerciales();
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