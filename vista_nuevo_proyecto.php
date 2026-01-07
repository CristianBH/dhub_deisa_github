<?php include('header.php');?>


<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Nuevo proyecto</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Proyectos</a></li>
                            <li class="breadcrumb-item active">Nuevo proyecto</li>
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
                                    <button onclick="guardar_insert()" type="button" class="btn btn-success add-btn"><i class="ri-save-3-line align-bottom me-1"></i> Guardar</button>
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
                                            <input type="text" id="fecha_inicio_venta" class="form-control flatpickr-input" data-provider="flatpickr" data-date-format="Y-m-d" data-altFormat="d-m-Y" readonly="readonly">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Término de venta*</label>
                                            <input type="text" id="fecha_termino_venta" class="form-control flatpickr-input" data-provider="flatpickr" data-date-format="Y-m-d" data-altFormat="d-m-Y" readonly="readonly">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label">Inicio de escritura</label>
                                            <input type="text" id="fecha_inicio_escritura" class="form-control flatpickr-input" data-provider="flatpickr" data-date-format="Y-m-d" data-altFormat="d-m-Y" readonly="readonly">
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
$("#menu_nuevo_proyecto").addClass("active");
$("#menu_Proyecto").addClass("active");
$("#menu_Proyecto").attr("aria-expanded", "true");   

$(document).ready(function(){
    lista_empresa();
    
});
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
function guardar_insert(){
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
    var api = new Api("proyecto", "ingresar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                msg('Ingresado correctamente.','success');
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