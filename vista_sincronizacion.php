<?php include('header.php');?>
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Sincronización</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Sincronización</a></li>
                            <li class="breadcrumb-item active">Sincronización</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <input type="hidden" id="id_empresa_activa" value="0">

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1">Sincronización Simplify</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Proyecto</th>
                                    <th>Fecha última sincronización</th>
                                    <th>Sincronizar</th>
                                </tr>
                            </thead>
                            <tbody id="proy_sincro"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1">Sincronización Mobysuite</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table color-bordered-table primary-bordered-table" style="font-size:14px !important;">
                            <thead>
                                <tr>
                                    <th>Proyecto</th>
                                    <th>Fecha última sincronización</th>
                                    <th>Sincronizar</th>
                                </tr>
                            </thead>
                            <tbody id="proy_sincro2"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1">Sincronización personalizada</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table color-bordered-table primary-bordered-table" style="font-size:14px !important;">
                            <thead>
                                <tr>
                                    <th>Proyecto</th>
                                    <th>Fecha última sincronización</th>
                                    <th>Sincronizar</th>
                                </tr>
                            </thead>
                            <tbody id="proy_sincro3"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        



<!-- <div class="modal fade modal-exito" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="panel panel-success">
                <div class="panel-heading"> SINCRONIZACIÓN
                    <div class="pull-right"><a href="#" data-dismiss="modal" aria-hidden="true"><i class="ti-close"></i></a> </div>
                </div>
                <div class="panel-wrapper collapse in" aria-expanded="true">
                    <div class="panel-body">
                        <h6>Sincronización terminada correctamente.</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-error" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="panel panel-danger">
                <div class="panel-heading"> SINCRONIZACIÓN
                    <div class="pull-right"><a href="#" data-dismiss="modal" aria-hidden="true"><i class="ti-close"></i></a> </div>
                </div>
                <div class="panel-wrapper collapse in" aria-expanded="true">
                    <div class="panel-body">
                        <h6>Sincronizacón interrumpida, intentelo nuevamente.</h6>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div> -->

    </div>
    <!-- container-fluid -->
</div>
<?php include('footer.php');?>

<script>

$('.icon-close').trigger('click');
$(document).ready(function() {
    get_proyectos_sincro();
    get_proyectos_sincro_mobysuite();
    get_proyectos_sincro_personalizados();
});


function get_proyectos_sincro() {
    var api = new Api('proyecto', 'proyectos_sincro');

    var datos = {};
    datos.estado = 1;

    api.request(datos,
        function(resp) {
            var html='';
            for (var i=0;i<resp.length;i++) {
                for(var j=0;j<resp[i].proyectos.length;j++){

                
                    html+='<tr>'+
                                '<td valign="middle">'+resp[i].proyectos[j].nombre+'</td>'+
                                '<td valign="middle">'+resp[i].proyectos[j].fecha_ultima_sincro+'</td>'+
                                '<td><button id="btnsincro_'+resp[i].proyectos[j].id+'" type="button" class="btn btn-primary btn-load waves-effect waves-light btn-sincro-dis" onclick="exe_sincro('+resp[i].proyectos[j].id+')">Sincronizar</button></td>'+
                            '</tr>';
                }
            }

            $('#proy_sincro').html(html);

        },
        function(resp) {
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'GET'
    );
}

function exe_sincro(id_proyecto){
    var api = new Api('sincro', 'unidades_urmeneta');
    var datos = {};
    datos.id = id_proyecto;

    $('.btn-sincro-dis').prop('disabled', true);
    $('#btnsincro_'+id_proyecto).html('<span class="d-flex align-items-center"><span class="spinner-border flex-shrink-0" role="status"><span class="visually-hidden">Sincronizando...</span></span><span class="flex-grow-1 ms-2">Sincronizando...</span></span>');
    api.request(datos,
        function(resp) {
            //if (resp.estado == 1) {}
            //console.log('1'); 
            //console.log(resp); 

            $('.btn-sincro-dis').prop('disabled', false);
            $('#btnsincro_'+id_proyecto).html('Sincronizar');

            msg('Sincronizado correctamente.','success');
            get_proyectos_sincro();
        }, 
        function (resp) { 
            //console.log('2'); 
            //console.log(resp);
            
            $('.btn-sincro-dis').prop('disabled', false);
            $('#btnsincro_'+id_proyecto).html('Sincronizar');

            msg('Error en la sincronización.','error');
        }
    );
}

function get_proyectos_sincro_mobysuite() {
    var api = new Api('proyecto', 'proyectos_sincro_mobysuite');
    var datos = {};
    datos.estado = 1;
    api.request(datos,
        function(resp) {
            var html='';
            for (var i=0;i<resp.length;i++) {
                for(var j=0;j<resp[i].proyectos.length;j++){
                    html+='<tr>'+
                                '<td valign="middle">'+resp[i].proyectos[j].nombre+'</td>'+
                                '<td valign="middle">'+resp[i].proyectos[j].fecha_ultima_sincro+'</td>'+
                                // '<td><button id="btnsincromobysuite_'+resp[i].proyectos[j].id+'" class="btn btn-primary btn-rounded waves-effect waves-light btn-sincro-dis" type="button" onclick="exe_sincro_mobysuite('+resp[i].proyectos[j].id+')"><span class="btn-label"><i class="fa fa-exchange"></i></span>Sincro</button></td>'+
                                '<td><button id="btnsincromobysuite_'+resp[i].proyectos[j].id+'" type="button" class="btn btn-primary btn-load waves-effect waves-light btn-sincro-dis" onclick="exe_sincro_mobysuite('+resp[i].proyectos[j].id+')">Sincronizar</button></td>'+
                                '</tr>';
                }
            }
            $('#proy_sincro2').html(html);
        },
        function(resp) {
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'GET'
    );
}
function exe_sincro_mobysuite(id_proyecto){
    var api = new Api('sincro', 'unidades_mobysuite');
    var datos = {};
    datos.id = id_proyecto;

    $('.btn-sincro-dis').prop('disabled', true);
    $('#btnsincromobysuite_'+id_proyecto).html('<span class="d-flex align-items-center"><span class="spinner-border flex-shrink-0" role="status"><span class="visually-hidden">Sincronizando...</span></span><span class="flex-grow-1 ms-2">Sincronizando...</span></span>');
    api.request(datos,
        function(resp) {

            $('.btn-sincro-dis').prop('disabled', false);
            $('#btnsincromobysuite_'+id_proyecto).html('Sincronizar');

            msg('Sincronizado correctamente.','success');
            get_proyectos_sincro_mobysuite();
        }, 
        function (resp) { 
            $('.btn-sincro-dis').prop('disabled', false);
            $('#btnsincromobysuite_'+id_proyecto).html('Sincronizar');

            msg('Error en la sincronización.','error');
        }
    );
}

function get_proyectos_sincro_personalizados() {
    var api = new Api('proyecto', 'proyectos_sincro_personalizado');

    var datos = {};
    datos.estado = 1;
    datos.id_proyecto = [35];

    api.request(datos,
        function(resp) {
            var html='';
            for(var j=0;j<resp.proyectos.length;j++){
                html+='<tr>'+
                            '<td valign="middle">'+resp.proyectos[j].nombre+'</td>'+
                            '<td valign="middle">'+resp.proyectos[j].fecha_ultima_sincro+'</td>'+
                            // '<td><button id="btnsincro_'+resp.proyectos[j].id+'" class="btn btn-primary btn-rounded waves-effect waves-light btn-sincro-dis" type="button" onclick="exe_sincro_personalizados('+resp.proyectos[j].id+')"><span class="btn-label"><i class="fa fa-exchange"></i></span>Sincro</button></td>'+
                            '<td><button id="btnsincro_'+resp.proyectos[j].id+'" type="button" class="btn btn-primary btn-load waves-effect waves-light btn-sincro-dis" onclick="exe_sincro_personalizados('+resp.proyectos[j].id+')">Sincronizar</button></td>'+
                        '</tr>';
            }

            $('#proy_sincro3').html(html);

        },
        function(resp) {
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'GET'
    );
}
function exe_sincro_personalizados(id_proyecto){
    var api = new Api('sincro', 'unidades_limit');
    var datos = {};
    datos.id = id_proyecto;

    $('.btn-sincro-dis').prop('disabled', true);
    $('#btnsincro_'+id_proyecto).html('<span class="d-flex align-items-center"><span class="spinner-border flex-shrink-0" role="status"><span class="visually-hidden">Sincronizando...</span></span><span class="flex-grow-1 ms-2">Sincronizando...</span></span>');
    api.request(datos,
        function(resp) {

            $('.btn-sincro-dis').prop('disabled', false);
            $('#btnsincro_'+id_proyecto).html('Sincronizar');

            msg('Sincronizado correctamente.','success');
            get_proyectos_sincro_personalizados();
        }, 
        function (resp) { 

            $('.btn-sincro-dis').prop('disabled', false);
            $('#btnsincro_'+id_proyecto).html('Sincronizar');

            msg('Error en la sincronización.','error');
        }
    );
}    
</script>        