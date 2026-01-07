<?php include('header.php');?>
<link rel="stylesheet" href="assets/cdn/datatables/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="assets/cdn/datatables/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="assets/cdn/datatables/buttons.dataTables.min.css" />

<div id="modal-cliente" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Información del cliente</h5> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="input-group"> 
                    <input type="text" id="busqueda_cliente" class="form-control he38" placeholder="Buscar por rut o email"> 
                    <button type="button" class="btn waves-effect waves-light btn-info" onclick="buscar_cliente()"><i class="ri-search-line"></i></button>
                </div>

                <hr>

                <input type="hidden" id="id_unidad_hidden" class="form-control"> 
                <input type="hidden" id="id_unidad_moby_hidden" class="form-control"> 

                <div class="mb-3">
                    <label class="control-label">Nombre*</label>
                    <input type="text" id="nombre_ingreso" class="form-control" placeholder=""> 
                </div>
                <div class="mb-3">
                    <label class="control-label">Apellido*</label>
                    <input type="text" id="apellido_ingreso" class="form-control" placeholder=""> 
                </div>
                <div class="mb-3">
                    <label class="control-label">Rut*</label>
                    <input type="text" id="rut_ingreso" class="form-control rut_mask" placeholder=""> 
                </div>
                <div class="mb-3">
                    <label class="control-label">Email*</label>
                    <input type="email" id="email_ingreso" class="form-control" placeholder=""> 
                </div>
                <div class="mb-3">
                    <label class="control-label">Teléfono</label>
                    <input type="tel" id="telefono_ingreso" class="form-control telefono_mask" placeholder=""> 
                </div>

            </div>
            <div class="modal-footer">
                <div class="row w-100">
                    <div class="col-md-6">
                        <i>*Obligatorio</i>
                    </div>
                    <div class="col-md-6 text-end">
                        <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success waves-effect" id="btn-continuar" onclick="sgte_reserva()">Continuar</button>
                    </div>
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
                    <h4 class="mb-sm-0">Nueva reserva</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Sala de ventas</a></li>
                            <li class="breadcrumb-item active">Nueva reserva</li>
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

                                <div class="col-xxl-2 col-sm-4">
                                    <div>
                                        <select class="form-select" id="select_tipo" onchange="get_registros()">
                                            <option value="">Todos</option>
                                            <option value="Departamento">Departamento</option>
                                            <option value="Bodega">Bodega</option>
                                            <option value="Estacionamiento">Estacionamiento</option>
                                        </select>
                                    </div>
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

<script>
$("#SalaDeVentas").addClass("show");
$("#menu_reservar").addClass("active");
$("#menu_SalaDeVentas").addClass("active");
$("#menu_SalaDeVentas").attr("aria-expanded", "true");    

$(document).ready(function(){
    $('.tabla_datos').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json"
        },
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    });
    //$('.mydatepicker').datepicker();

    $('.telefono_mask').mask('(+00) 0 0000 0000');
    $(".rut_mask").mask("00.000.000-h", { reverse: true, translation: { "h": { pattern: /[0-9|k]/, optional: false } } });


    $('#id_proyecto').change(function() {
        localStorage.setItem('id_proyecto', $('#id_proyecto').val());
        get_categoria_unidad();
        // get_registros();
    });
    $('#id_empresa').change(function() {
        localStorage.setItem('id_empresa', $('#id_empresa').val());
        $('#id_empresa_activa').val($('#id_empresa option:selected').val());
        lista_proyecto('id_proyecto', 1);
    });
    
    lista_empresa('id_empresa', 0);
});
function lista_empresa(div, id_empresa) {
    if (id_empresa == '') {
        id_empresa = 0;
    }
    var tipo_usuario = sessionStorage.getItem("user_id_tipo_usuario");
    var id_usuario = sessionStorage.getItem("user_id");

    var api = new Api('empresa', 'empresas_broker');
    var datos = {};
    datos.estado = 1;
    if(tipo_usuario==3){
        datos.id_usuario = id_usuario;
    }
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
    var id_proyecto = 0;
    var id_empresa = $('#id_empresa_activa').val();
    var api = new Api('proyecto', 'proyectos_broker');
    var tipo_usuario = sessionStorage.getItem("user_id_tipo_usuario");
    var id_usuario = sessionStorage.getItem("user_id");

    var datos = {};
    datos.estado = 1;
    datos.id_empresa = id_empresa;
    if(tipo_usuario==3){
        datos.id_usuario = id_usuario;
    }

    // var id_proyecto = 0;
    // var id_empresa = $('#id_empresa_activa').val();
    // var api = new Api('proyecto', 'ver_registros');

    // var datos = {};
    // datos.estado = 1;
    // datos.id_empresa = id_empresa;

    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                var selected = '';
                var id_proyecto_activo = '';
                $("#" + div).html('<option value="">Todos los proyectos</option>');
                for (var key in resp.registros) {
                    if(localStorage.getItem('id_proyecto')==resp.registros[key].id){
                        selected = 'selected';
                        id_proyecto_activo = localStorage.getItem('id_proyecto');
                        fecha_inicio = resp.registros[key].inicio_venta;
                    }else{
                        selected = '';
                    }
                    $("#" + div).append(
                        '<option value="' + resp.registros[key].id + '" '+selected+'>' + resp.registros[key].nombre + "</option>"
                    );
                }
            } else {
                $("#" + div).html('');
            }

            // $("#" + div).select2();
            if(traer_datos==1){
                get_categoria_unidad();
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
function get_categoria_unidad(){
    var id_proyecto = $('#id_proyecto').val();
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
			$('#select_tipo').html(html); 
            get_registros();
        },
        function (resp) {
            //console.log(resp);
            $('#btn-continuar').prop('disabled', false).text('Continuar');
        },
        "GET"
    );
}
function get_registros(){
    if(sessionStorage.getItem("user_id")){
        if(sessionStorage.getItem("user_id_tipo_usuario")==1){
            var id_usuario = '';
        }else{
            var id_usuario = sessionStorage.getItem("user_id");
        }
    }else{
        top.location.href="login";
    }
    var tipo = $('#select_tipo').val();
    var datos = {};
    datos.id_proyecto = $('#id_proyecto').val();
    datos.id_usuario = id_usuario;
    datos.estado_unidad = 1;
    datos.tipo = tipo;
    var api = new Api("unidad", "ver_registros_admin");
    api.request(
        datos,
        function (resp) {
            var html = '<table class="tabla_datos table table-bordered dt-responsive nowrap table-striped align-middle size10" cellspacing="0" width="100%">'+
                            '<thead>'+
                                '<tr>'+
                                    '<th>Unidad</th>'+
                                    '<th>Tipo</th>'+
                                    '<th>Tipología</th>'+
                                    '<th>Precio</th>'+
                                    '<th>Proyecto</th>'+
                                    '<th>Etapa</th>'+
                                    '<th>Piso</th>'+
                                    '<th>Orientación</th>'+
                                    '<th>Metraje</th>'+
                                    // '<th>Fecha Reserva</th>'+
                                    // '<th>Fecha Promesa</th>'+
                                    // '<th>Fecha Escritura</th>'+
                                    '<th>Estado</th>'+
                                '</tr>'+
                            '</thead><tbody>';
            if(resp.estado==1){    
                for(var i=0;i<resp.registros.length;i++){
                    //console.log(resp.registros[i]);
                    if(resp.registros[i].estado_unidad.id==1){
                        var estado_unidad = '<button class="btn btn-block btn-primary" onclick="open_nueva_reserva('+resp.registros[i].id_unidad+','+resp.registros[i].id_mobysuite+')">Reservar</button>';
                    }else{
                        var estado_unidad = '';
                    }
                    html+='<tr>'+
                                '<td>'+resp.registros[i].numeto_depto+'</td>'+
                                '<td>'+resp.registros[i].tipo+'</td>'+
                                '<td>'+resp.registros[i].tipologia+'</td>'+
                                '<td>UF '+number_format(resp.registros[i].precio_broker,0,',','.')+'</td>'+
                                '<td>'+resp.registros[i].proyecto.nombre+'</td>'+
                                // '<td>'+
                                //     '<ul class="list-unstyled mb0">'+
                                //         '<li><b>Venta:</b> UF '+number_format(resp.registros[i].precio_uf,0,',','.')+'</li>'+
                                //         '<li><b>Lista:</b> UF '+number_format(resp.registros[i].precio_lista,0,',','.')+'</li>'+
                                //         '<li><b>Lista Original:</b> UF '+number_format(resp.registros[i].precio_lista_original,0,',','.')+'</li>'+
                                //         '<li><b>Inmobiliaria:</b> UF '+number_format(resp.registros[i].precio_inmobiliaria,0,',','.')+'</li>'+
                                //         '<li><b>Min. Inmobiliaria:</b> UF '+number_format(resp.registros[i].precio_minimo_inmobiliaria,0,',','.')+'</li>'+
                                //     '</ul>'+
                                // '</td>'+
                                '<td>'+resp.registros[i].estado_texto+'</td>'+
                                '<td>'+resp.registros[i].piso+'</td>'+
                                '<td>'+resp.registros[i].orientacion+'</td>'+
                                '<td>'+
                                    '<ul class="list-unstyled mb0">'+
                                        '<li><b>Sup. interior:</b> '+resp.registros[i].sup_interio+'m<sup>2</sup></li>'+
                                        '<li><b>Sup. Terraza:</b> '+resp.registros[i].sup_terraza+'m<sup>2</sup></li>'+
                                        '<li><b>Sup. Jardin:</b> '+resp.registros[i].sup_jardin+'m<sup>2</sup></li>'+
                                        '<li><b>Sup. Azotea:</b> '+resp.registros[i].sup_azotea+'m<sup>2</sup></li>'+
                                        '<li><b>Sup. Útil:</b> '+resp.registros[i].sup_util+'m<sup>2</sup></li>'+
                                        '<li><b>Sup. Loggia:</b> '+resp.registros[i].sup_loggia+'m<sup>2</sup></li>'+
                                        '<li><b>Sup. Total:</b> '+resp.registros[i].sup_total+'m<sup>2</sup></li>'+
                                    '</ul>'+
                                '</td>'+
                                // '<td>'+format_fecha(resp.registros[i].fecha_reserva)+'</td>'+
                                // '<td>'+format_fecha(resp.registros[i].fecha_promesa)+'</td>'+
                                // '<td>'+format_fecha(resp.registros[i].fecha_escritura)+'</td>'+
                                '<td align="center">'+estado_unidad+'</td>'+
                            '</tr>';
                }
            } 
            html+='</tbody></table>';
            $('#container_table').html(html);
            
            $('.tabla_datos').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json"
                },
                dom: 'lBfrtip',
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
function buscar_cliente(){
    var buscar = $('#busqueda_cliente').val();
    if(buscar==''){
        msg('Ingrese un RUT o email.','error');
    }else{
        var datos = {};
        datos.buscar = buscar;
        var api = new Api("reserva", "ver_registros");
        api.request(
            datos,
            function (resp) {
                if(resp.estado == 1){
                    $('#nombre_ingreso').val(resp.registros[0].nombre_reserva);
                    $('#apellido_ingreso').val(resp.registros[0].apellido_reserva);
                    $('#rut_ingreso').val(resp.registros[0].rut_reserva);
                    $('#email_ingreso').val(resp.registros[0].email_reserva);
                    $('#telefono_ingreso').val(resp.registros[0].telefono_reserva);
                }else{
                    msg('No se encontraron coincidencias.','error');
                }
            },
            function (resp) { 
                //console.log(resp); 
            },
            "GET"
        );
    }
    
}
function open_nueva_reserva(id_unidad, id_mobysuite){
    $('#nombre_ingreso').val('');
    $('#apellido_ingreso').val('');
    $('#rut_ingreso').val('');
    $('#email_ingreso').val('');
    $('#telefono_ingreso').val('');
    $('#id_unidad_hidden').val(id_unidad);
    $('#id_unidad_moby_hidden').val(id_mobysuite);
    $('#modal-cliente').modal('show');
}
function sgte_reserva(){
    if(sessionStorage.getItem("user_id")){
        var id_usuario = sessionStorage.getItem("user_id");
    }else{
        top.location.href="login";
    }

    var nombre = $('#nombre_ingreso').val();
    var apellido = $('#apellido_ingreso').val();
    var rut = $('#rut_ingreso').val();
    var email = $('#email_ingreso').val();
    var telefono = $('#telefono_ingreso').val();
    var id_unidad = $('#id_unidad_hidden').val();
    var id_unidad_moby = $('#id_unidad_moby_hidden').val();

    var valor_uf=$('#uf_hidden').val();
    
    if(nombre==''){
        msg('Debe ingresar el nombre.','error');
        $('#nombre_ingreso').focus();
        return;
    }
    if(apellido==''){
        msg('Debe ingresar el apellido.','error');
        $('#apellido_ingreso').focus();
        return;
    }
    if(rut==''){
        msg('Debe ingresar el rut.','error');
        $('#rut_ingreso').focus();
        return;
    }
    if(!Rut(rut)){
        $('#rut_ingreso').focus();
        return;
    }
    if(email==''){
        msg('Debe ingresar el email.','error');
        $('#email_ingreso').focus();
        return;
    }
    if(validarEmail(email)){
        msg('Debe ingresar un email válido.','error');
        $('#email_ingreso').focus();
        return;
    }

    $('#btn-continuar').prop('disabled', true).text('Cargando...');

    var datos = {};
    datos.nombre = nombre;
    datos.apellido = apellido;
    datos.rut = rut;
    datos.email = email;
    datos.telefono = telefono;
    datos.id_usuario = id_usuario;
    datos.id_unidad = id_unidad;
    datos.valor_uf = valor_uf;
    var api = new Api("reserva", "ingresar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                if(parseInt(id_unidad_moby)>0){
                    envio_mobysuite_cambio_estado(id_unidad_moby, 'RESERVADO');
                }

                $('#btn-continuar').prop('disabled', false).text('Continuar');
                $('#modal-cliente').modal('hide');
                setTimeout(function(){
                    top.location.href="reservas_broker?id="+resp.id
                },1000);
            }else{
                if(resp.estado == 2){
                    msg('La unidad ya se encuentra reservada.','error');
                    $('#btn-continuar').prop('disabled', false).text('Continuar');
                }else{
                    msg('Error, intentelo nuevamente más tarde.','error');
                    $('#btn-continuar').prop('disabled', false).text('Continuar');
                }
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "POST"
    );
}
</script>       