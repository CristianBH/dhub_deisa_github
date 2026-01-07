<?php extract($_REQUEST);?>
<?php include('header.php');?>

<input id="id_hidden" type="hidden" name="" value="<?php echo $id; ?>">

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Editar proyecto</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Proyectos</a></li>
                            <li class="breadcrumb-item active">Editar proyecto</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1"></h5>
                            <div class="flex-shrink-0">
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="proyectos" class="btn btn-secondary add-btn me-2"><i class="ri-close-line align-bottom me-1"></i> Cancelar</a>
                                    <button onclick="guardar_edit()" type="button" class="btn btn-success add-btn"><i class="ri-save-3-line align-bottom me-1"></i> Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-border-top nav-border-top-primary mb-3" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#nav-border-top-general" role="tab" aria-selected="true">
                                    General 
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#nav-border-top-sincro" role="tab" aria-selected="false">
                                    Sincronización 
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="nav-border-top-general" role="tabpanel">
                                <div class="row gy-4">
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Empresa</label>
                                            <select id="empresa" class="form-select"></select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Nombre*</label>
                                            <input type="text" id="nombre" class="form-control" placeholder=""> 
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Descuento máximo*</label>
                                            <div class="input-group">
                                                <input type="number" id="dscto_max" class="form-control" placeholder="">
                                                <span class="input-group-text" id="basic-addon2">%</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Dirección*</label>
                                            <input type="text" id="direccion" class="form-control" placeholder=""> 
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Latitud*</label>
                                            <input type="text" id="latitud" class="form-control" placeholder=""> 
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Longitud*</label>
                                            <input type="text" id="longitud" class="form-control" placeholder=""> 
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Inicio de venta*</label>
                                            <input type="text" id="fecha_inicio_venta" class="form-control flatpickr-input" readonly="readonly">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Término de venta*</label>
                                            <input type="text" id="fecha_termino_venta" class="form-control flatpickr-input" readonly="readonly">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Inicio de escritura</label>
                                            <input type="text" id="fecha_inicio_escritura" class="form-control flatpickr-input" readonly="readonly">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Proyección en meses*</label>
                                            <input type="number" id="proyeccion_meses" class="form-control" placeholder="">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Estado activo</label>
                                            <div class="form-check form-switch form-switch-lg form-switch-success text-center">
                                                <input class="form-check-input" type="checkbox" role="switch" id="estado">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                </div>
                                <div class="row mt-5">
                                    <div class="col-md-6">
                                        <i>* Obligatorios</i>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="nav-border-top-sincro" role="tabpanel">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title mb-0 flex-grow-1">Mobysuite</h4>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-group mb-3">
                                                    <label class="control-label">ID</label>
                                                    <input type="text" id="id_moby" class="form-control" placeholder=""> 
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="control-label">Código abreviado</label>
                                                    <input type="text" id="codigo_moby" class="form-control" placeholder="GVC"> 
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="control-label">Nombre URL</label>
                                                    <input type="text" id="nombreurl_moby" class="form-control" placeholder=""> 
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="control-label">Usuario</label>
                                                    <input type="text" id="name_moby" class="form-control" placeholder=""> 
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label">Contraseña</label>
                                                    <input type="text" id="pass_moby" class="form-control" placeholder=""> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title mb-0 flex-grow-1">Simplify</h4>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <label class="control-label">ID</label>
                                                    <input type="text" id="id_simplify" class="form-control" placeholder=""> 
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title mb-0 flex-grow-1">DataHunter</h4>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <label class="control-label">ID</label>
                                                    <input type="text" id="id_datahunter" class="form-control" placeholder=""> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="alert alert-secondary shadow" role="alert">
                                    <strong>Importante: </strong> Debe estar ingresada la informacion de mobysuite o simplify, no ambas al mismo tiempo. 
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

<script>
$("#Proyecto").addClass("show");
$("#menu_proyectos").addClass("active");
$("#menu_Proyecto").addClass("active");
$("#menu_Proyecto").attr("aria-expanded", "true");   

var fiv,ftv,fie;
var optional_config = {
    altInput: true,
    altFormat: "d-m-Y",
    dateFormat: "Y-m-d",
    locale: "es"
}
$(document).ready(function(){
    fiv = $("#fecha_inicio_venta").flatpickr(optional_config);
    ftv = $("#fecha_termino_venta").flatpickr(optional_config);
    fie = $("#fecha_inicio_escritura").flatpickr(optional_config);
    lista_empresa(); 
});
function get_edit(){
    var id = $('#id_hidden').val();
    var datos = {};
    datos.id=id;
    var api = new Api("proyecto", "ver_registro");
    api.request(
        datos,
        function (resp) {
            $('#empresa').val(resp.registros.id_empresa);
            $('#nombre').val(resp.registros.nombre);
            $('#dscto_max').val(resp.registros.max_dscto_proyecto);
            $('#direccion').val(resp.registros.direccion);
            $('#latitud').val(resp.registros.latitud);
            $('#longitud').val(resp.registros.longitud);
            fiv.setDate(resp.registros.inicio_venta);
            ftv.setDate(resp.registros.fecha_termino_venta);
            fie.setDate(resp.registros.fecha_inicio_escritura);

            $('#proyeccion_meses').val(resp.registros.proyeccion_meses);
            (resp.registros.estado) ? $('#estado').prop("checked", true) : $('#estado').prop("checked", false);

            $('#id_moby').val(resp.registros.id_api_mobysuite); 
            $('#codigo_moby').val(resp.registros.codigo_mobysuite); 
            $('#nombreurl_moby').val(resp.registros.urlname_api_mobysuite); 
            $('#name_moby').val(resp.registros.name_api_mobysuite); 
            $('#pass_moby').val(resp.registros.pass_api_mobysuite); 
            $('#id_simplify').val(resp.registros.id_api); 
            $('#id_datahunter').val(resp.registros.id_dhunter);
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function lista_empresa() {
    var api = new Api('empresa', 'ver_registros');
    var datos = {};
    datos.estado = 1;
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                //console.log(resp);
                var html = '';
                for (var key in resp.registros) {
                    html+='<option value="' + resp.registros[key].id + '">' + resp.registros[key].nombre + '</option>';
                }
                $('#empresa').html(html);
                get_edit();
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
function guardar_edit(){
    var id = $('#id_hidden').val();
    var empresa = $('#empresa').val();
    var nombre = $('#nombre').val();
    var dscto_max = $('#dscto_max').val();
    var direccion = $('#direccion').val();
    var latitud = $('#latitud').val();
    var longitud = $('#longitud').val();
    var fecha_inicio_venta = $('#fecha_inicio_venta').val();
    var fecha_termino_venta = $('#fecha_termino_venta').val();
    var fecha_inicio_escritura = $('#fecha_inicio_escritura').val();
    var proyeccion_meses = $('#proyeccion_meses').val();
    var estado = ($('#estado').is(':checked')) ? 1 : 0;

    var id_moby = $('#id_moby').val(); 
    var codigo_moby = $('#codigo_moby').val(); 
    var nombreurl_moby = $('#nombreurl_moby').val(); 
    var name_moby = $('#name_moby').val(); 
    var pass_moby = $('#pass_moby').val(); 
    var id_simplify = $('#id_simplify').val(); 
    var id_datahunter = $('#id_datahunter').val(); 

    if(nombre==''){
        $('#nombre').focus();
        msg('Debe ingresar el nombre.','error');
        return;
    }
    if(dscto_max==''){
        $('#dscto_max').focus();
        msg('Debe ingresar un descuento máximo para promociones.','error');
        return;
    }

    if(direccion==''){
        $('#direccion').focus();
        msg('Debe ingresar la dirección.','error');
        return;
    }
    if(latitud==''){
        $('#latitud').focus();
        msg('Debe ingresar la latitud.','error');
        return;
    }
    if(longitud==''){
        $('#longitud').focus();
        msg('Debe ingresar la longitud.','error');
        return;
    }
    if(fecha_inicio_venta==''){
        $('#fecha_inicio_venta').focus();
        msg('Debe ingresar la fecha de inicio de ventas.','error');
        return;
    }
    if(fecha_termino_venta==''){
        $('#fecha_termino_venta').focus();
        msg('Debe ingresar la fecha de término de ventas.','error');
        return;
    }
    if(proyeccion_meses==''){
        $('#proyeccion_meses').focus();
        msg('Debe ingresar la proyeccion en meses.','error');
        return;
    }
    if((id_moby>0) && (id_simplify>0)){
        msg('Solo debe haber un ID de mobysuite o Simplify ingresado.','error');
        return;
    }
    
    var datos = {};
    datos.id = id;
    datos.empresa = empresa;
    datos.nombre = nombre;
    datos.dscto_max = dscto_max;
    datos.direccion = direccion;
    datos.latitud = latitud;
    datos.longitud = longitud;
    datos.fecha_inicio_venta = fecha_inicio_venta;
    datos.fecha_termino_venta = fecha_termino_venta;
    datos.fecha_inicio_escritura = fecha_inicio_escritura;
    datos.proyeccion_meses = proyeccion_meses;
    datos.estado = estado;
    datos.id_moby = id_moby;
    datos.codigo_moby = codigo_moby;
    datos.nombreurl_moby = nombreurl_moby;
    datos.name_moby = name_moby;
    datos.pass_moby = pass_moby;
    datos.id_simplify = id_simplify;
    datos.id_datahunter = id_datahunter;
    var api = new Api("proyecto", "modificar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                msg('Editado correctamente.','success');
                top.location.href="proyectos";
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