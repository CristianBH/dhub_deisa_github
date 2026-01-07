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

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Proyectos</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Proyectos</a></li>
                            <li class="breadcrumb-item active">Proyectos</li>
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
                                    <a href="nuevo_proyecto" class="btn btn-primary add-btn"><i class="ri-add-line align-bottom me-1"></i> Nuevo proyecto</a>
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

<script>
$("#Proyecto").addClass("show");
$("#menu_proyectos").addClass("active");
$("#menu_Proyecto").addClass("active");
$("#menu_Proyecto").attr("aria-expanded", "true");  

$(document).ready(function(){
    get_proyectos();
});
function get_proyectos(){
    var datos = {};
    var api = new Api("proyecto", "ver_registros");
    api.request(
        datos,
        function (resp) {
            var html = '<table class="tabla_datos table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">'+
                            '<thead>'+
                                '<tr>'+
                                    '<th>ID</th>'+
                                    '<th>Nombre</th>'+
                                    '<th>Empresa</th>'+
                                    '<th>Dscto. máximo</th>'+
                                    '<th>Dirección</th>'+
                                    '<th>Inicio venta</th>'+
                                    '<th>Término venta</th>'+
                                    '<th>Inicio escritura</th>'+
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
                html+='<tr>'+
                            '<td>'+resp.registros[i].id+'</td>'+
                            '<td>'+resp.registros[i].nombre+'</td>'+
                            '<td>'+resp.registros[i].empresa.nombre+'</td>'+
                            '<td>'+resp.registros[i].max_dscto_proyecto+'%</td>'+
                            '<td>'+resp.registros[i].direccion+'</td>'+
                            '<td>'+format_fecha(resp.registros[i].inicio_venta)+'</td>'+
                            '<td>'+format_fecha(resp.registros[i].fecha_termino_venta)+'</td>'+
                            '<td>'+format_fecha(resp.registros[i].fecha_inicio_escritura)+'</td>'+
                            '<td data-order="'+resp.registros[i].estado+'">'+
                                '<div class="form-check form-switch form-switch-lg form-switch-success text-center ms-4">'+
                                    '<input class="form-check-input" type="checkbox" role="switch" onchange="cambio_estado('+resp.registros[i].id+')" id="estado_'+resp.registros[i].id+'" '+check+'>'+
                                '</div>'+
                            '</td>'+
                            '<td class="text-nowrap text-center">'+
                                '<button onclick="editar('+resp.registros[i].id+')" type="button" class="btn btn-sm btn-primary rounded-pill waves-effect waves-light"><i class="ri-pencil-fill"></i></button>'+
                                '<button onclick="confirmar_eliminar('+resp.registros[i].id+')" type="button" class="btn btn-sm btn-danger rounded-pill waves-effect waves-light ms-1"><i class="ri-delete-bin-line"></i></button>'+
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

function cambio_estado(id){
    if($('#estado_'+id).is(':checked')){
        var nuevo_estado = 1;
    }else{
        var nuevo_estado = 0;
    }
    var datos = {};
    datos.id = id;
    datos.estado = nuevo_estado;
    var api = new Api("proyecto", "estado");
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

function editar(id){
    top.location.href="editar_proyecto?id="+id;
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
    var api = new Api("proyecto", "eliminar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                get_proyectos();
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