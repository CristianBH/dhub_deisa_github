<?php include('header.php');?>
<link rel="stylesheet" href="assets/cdn/datatables/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="assets/cdn/datatables/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="assets/cdn/datatables/buttons.dataTables.min.css" />

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Condiciones comerciales</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Sala de Ventas</a></li>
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
                    <!-- <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1"></h5>
                            <div class="flex-shrink-0">
                                <div class="d-flex gap-1 flex-wrap">
                                    <button onclick="open_popup_condicion_comercial()" class="btn btn-primary add-btn"><i class="ri-add-line align-bottom me-1"></i> Nueva condición comercial</button>
                                </div>
                            </div>
                        </div>
                    </div> -->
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
$("#SalaDeVentas").addClass("show");
$("#menu_condicion_comercial_broker").addClass("active");
$("#menu_SalaDeVentas").addClass("active");
$("#menu_SalaDeVentas").attr("aria-expanded", "true");

$(document).ready(function(){
    get_condiciones_comerciales();
});

function get_condiciones_comerciales(){
    var tipo_usuario = sessionStorage.getItem("user_id_tipo_usuario");
    var id_usuario = sessionStorage.getItem("user_id");

    var datos = {};
    if(tipo_usuario==3){
        datos.id_usuario = id_usuario;
    }
    var api = new Api("condicion_comercial", "ver_registro_broker");
    api.request(
        datos,
        function (resp) {
            var html = '<table class="tabla_datos table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">'+
                            '<thead>'+
                                '<tr>'+
                                    '<th>Nombre</th>'+
                                    '<th>Documento</th>'+
                                    '<th>Proyecto</th>'+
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
                            '<td>'+resp.registros[i].nombre_condicion_comercial+'</td>'+
                            '<td title="'+resp.registros[i].documento_condicion_comercial+'">'+documento+'</td>'+
                            '<td>'+nombre_proyecto+'</td>'+
                        '</tr>';
            }
            html+='</tbody></table>';
            $('#container_table').html(html);

            $('.tabla_datos').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json"
                },
                dom: 'frtip',
                // buttons: [
                //     'copy', 'csv', 'excel', 'print'
                // ]
            });
        },
        function (resp) {
            //console.log(resp);
        },
        "GET"
    );
}
</script>