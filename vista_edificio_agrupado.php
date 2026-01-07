<?php
extract($_REQUEST);
?>
<?php include('header.php');?>
<input type="hidden" id="id_proy" value="0<?php echo $id_proyecto;?>">
<input type="hidden" id="id_empresa_activa" value="0">
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edificio</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboards</a></li>
                            <li class="breadcrumb-item active">Edificio</li>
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
                                        <select class="form-select" id="select_estados">
                                            <option value="">Todos los estados</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xxl-2 col-sm-4">
                                    <div>
                                        <input id="rango_fecha" type="text" class="form-control" data-provider="flatpickr" data-date-format="d/m/Y" data-range-date="true">
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div>
                                        <button onclick="filtrar()" type="button" class="btn btn-primary btn-label rounded-pill waves-effect waves-light"><i class="ri-filter-2-line label-icon align-middle rounded-pill fs-16 me-2"></i> Filtrar</button>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div>
                                        <button onClick="exportar()" type="button" class="btn btn-info btn-label rounded-pill waves-effect waves-light"><i class="ri-download-2-fill label-icon align-middle rounded-pill fs-16 me-2"></i> Exportar</button>
                                    </div>
                                </div>

                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Total unidades <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solamente unidades principales"></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value valor_total_unidades" data-target="0">0</span></h2>
                                <p class="mb-0 text-muted"><span class="color-FFF">.</span></p>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-success rounded-circle fs-2">
                                        <i data-feather="trello"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Min. inmobiliario <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Incluye todas las unidades (IVA incluido)"></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold">UF <span class="counter-value valor_total_min_inmobiliario" data-target="0">0</span></h2>
                                <p class="mb-0 text-muted"><span class="color-FFF">.</span></p>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-success rounded-circle fs-2">
                                        <i data-feather="dollar-sign"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Promesas <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solamente unidades principales."></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value valor_promesas" data-target="0">0</span></h2>
                                <p class="mb-0 text-muted">
                                    <span class="badge bg-light text-info mb-0 porcentaje_promesas">- %</span>
                                </p>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-danger rounded-circle fs-2">
                                        <i data-feather="activity"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Disponibles <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solamente unidades principales."></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value valor_disponibles" data-target="0">0</span></h2>
                                <p class="mb-0 text-muted">
                                    <span class="badge bg-light text-info mb-0 porcentaje_disponibles">- %</span>
                                </p>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-info rounded-circle fs-2">
                                        <i data-feather="thumbs-up"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Reservas <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solamente unidades principales. Estados: Reserva, Reserva aprobada y Reserva Firmada."></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value valor_reservas" data-target="0">0</span></h2>
                                <p class="mb-0 text-muted">
                                    <span class="badge bg-light text-info mb-0 porcentaje_reserva">- %</span>
                                </p>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-warning rounded-circle fs-2">
                                        <i data-feather="users"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Otros <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solamente unidades principales. Estados: Bloq. broker, Bloqueado y Pre-Reserva"></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value valor_otros" data-target="0">0</span></h2>
                                <p class="mb-0 text-muted">
                                    <span class="badge bg-light text-info mb-0 porcentaje_otros">- %</span>
                                </p>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-primary rounded-circle fs-2">
                                        <i data-feather="box"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Rendimiento del proyecto <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Total venta esperada sobre minimo inmobiliario"></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value porcentaje_cumplimiento" data-target="0">0</span>%</h2>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-secondary rounded-circle fs-2">
                                        <i data-feather="trending-up"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Total venta esperada <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Incluye todas las unidades"></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold">UF <span class="counter-value venta_total_esperado" data-target="0">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-secondary rounded-circle fs-2">
                                        <i data-feather="trending-up"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Venta a la fecha <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Todas las unidades unidades en reserva, promesas o escritura"></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold">UF <span class="counter-value valor_total_unidad_fecha" data-target="0">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-secondary rounded-circle fs-2">
                                        <i data-feather="trending-up"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Stock por vender <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Todas las unidades disponibles y bloqueadas. (Precio min. actual inmobiliario)"></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold">UF <span class="counter-value valor_total_salaventa" data-target="0">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-secondary rounded-circle fs-2">
                                        <i data-feather="trending-up"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">UF/m<sup>2</sup> promedio por vender <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solo unidades disponibles"></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value prom_x_vender_m2" data-target="0">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-secondary rounded-circle fs-2">
                                        <i data-feather="trending-up"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">UF/m<sup>2</sup> promedio vendido <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solo unidades en promesa o escritura"></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value prom_vendido_m2" data-target="0">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-xs flex-shrink-0">
                                    <span class="avatar-title bg-secondary rounded-circle fs-2">
                                        <i data-feather="trending-up"></i>
                                    </span>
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
                    <div class="card-body border border-dashed border-end-0 border-start-0">
                        <div class="row justify-content-center justify-content-lg-between">
                            <div class="col-auto mb-2">
                                <div class="btn-group m-b-20">
                                    <a class="btn waves-effect btn-outline-primary" href="edificio">Por Líneas</a>
                                    <a class="btn waves-effect btn-primary" href="edificio_agrupado">Agrupados</a>
                                </div>
                            </div>
                            <div class="col-auto mb-2">
                                <div class="m-b-20 relative">
                                    <button type="button" class="btn waves-effect btn-primary btn-outline btn_filter_porlinea" onclick="open_filtrar_porlinea()">Por Línea</button>

                                    <div class="checklist_linea">
                                        <div class="triangle_up"></div>
                                        <ul class="opts_filter_porlinea"></ul>
                                        <button class="btn btn-block btn-info" onclick="filtrar_porlinea()">FILTRAR</button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-auto">
                                <blockquote class="blockquote custom-blockquote blockquote-dark rounded shadow mb-0 block-especial">
                                    <span class="p-1 fs-6">Simbología: </span>
                                    <label class="p-1 fs-7 text-white bg_disponible">Disponible</label>
                                    <label class="p-1 fs-7 text-white bg_reservado">Reservado</label>
                                    <label class="p-1 fs-7 text-white bg_promesado">Promesado</label>
                                    <label class="p-1 fs-7 text-white bg_comprado">Escriturado</label>
                                    <label class="p-1 fs-7 text-white bg_bloqueo_broker">Bloqueado</label>
                                    <label class="p-1 fs-7 precio_cambiado">Cambio Manual (Bloq. sincro)</label>
                                    <label class="p-1 fs-7 position-relative" style="border:0.5px solid #CCC;">Asignado Broker <div class="triangulo"></div></label>
                                </blockquote>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12" id="contenedor_tabla">
                <div class="card" style="overflow: auto;height:81vh">
                    <div class="card-body">
                        <table class="mx-auto table_edificio" cellpadding="0" style="border-collapse: separate;">
                            <thead id="cabecera_tabla_dashboard" class="header_fixed_table"></thead>
                            <tbody id="tbody_tabla_dashboard2"></tbody>
                        </table> 
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- container-fluid -->
</div>
<div id="precioListaModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Información</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <div class="modal-body">

                <ul class="nav nav-tabs nav-justified mb-3" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#border-navs-home" role="tab" aria-selected="false">Unidad</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#border-navs-profile" role="tab" aria-selected="false">Negocio</a>
                    </li>
                </ul>

                <div class="tab-content text-muted">
                    <div class="tab-pane active" id="border-navs-home" role="tabpanel">
                        <input type="hidden" id="preciomininmobi_sim">
                        <table class="table table-bordered table-sm">
                            <tr>
                                <th class="mod_tipo">Departamento</th>
                                <td class="mod_numero">-</td>
                            </tr>
                            <tr>
                                <th>Tipología</th>
                                <td class="mod_tipologia">-</td>
                            </tr>
                            <tr>
                                <th>Orientación</th>
                                <td class="mod_orientacion">-</td>
                            </tr>
                            <tr>
                                <th>Estado</th>
                                <td class="mod_estado">-</td>
                            </tr>
                            <tr>
                                <th>UF mt<sup>2</sup></th>
                                <td class="mod_ufmt2">-</td>
                            </tr>
                        </table>
                        <table class="table table-bordered table-sm">
                            <tr>
                                <th>Sup. azotea</th>
                                <th>Sup. interior</th>
                                <th>Sup. jardin</th>
                                <th>Sup. loggia</th>
                                <th>Sup. terraza</th>
                                <th>Sup. total</th>
                                <th>Sup. útil</th>
                            </tr>
                            <tr>
                                <td class="mod_supazotea">-</td>
                                <td class="mod_supinterior">-</td>
                                <td class="mod_supjardin">-</td>
                                <td class="mod_suploggia">-</td>
                                <td class="mod_supterraza">-</td>
                                <td class="mod_suptotal">-</td>
                                <td class="mod_suputil">-</td>
                            </tr>
                        </table>
                        <table class="table table-bordered table-sm">
                            <!-- <tr>
                                <th colspan="2" width="170">Venta 24D</th>
                                <td class="mod_24d">-</td>
                            </tr> -->
                            <tr>
                                <th colspan="2">Precio lista</th>
                                <td class="mod_preciolista">-</td>
                            </tr>
                            <!-- <tr>
                                <th colspan="2">Precio lista original</th>
                                <td class="mod_preciolistaoriginal">-</td>
                            </tr> -->
                            <tr>
                                <th colspan="2">Precio min. Original</th>
                                <td valign="middle">
                                    <div class="row">
                                        <div class="col-xs-5">
                                            <span class="mod_precioinmobiliaria">-</span>
                                        </div>
                                        <div class="col-xs-7 content_sim">
                                            <div class="input-group input-group-sm"> 
                                                <input type="hidden" id="precioinmobi_sim" name="example-input1-group2" class="form-control" placeholder="" style="height:22px">
                                                <input type="hidden" id="idunidad_sim" class="form-control" placeholder="">
                                            </div>
                                        </div>
                                    </div>  
                                </td>
                            </tr>
                            <tr>
                                <th>Precio min. Actual Inmobiliario</th>
                                <th width="30"><button class="btn btn-outline btn-light btn-sm" onclick="open_edit_min_inmobiliario()"><i class="ri-edit-2-fill"></i></button></th>
                                <td class="mod_preciomininmobiliaria">-</td>
                            </tr>
                            <tr>
                                <th colspan="2">Precio de Venta</th>
                                <td class="mod_preciouf font-bold">-</td>
                            </tr>

                            <tr>
                                <th colspan="2">Fecha reserva</th>
                                <td class="mod_fechareserva">-</td>
                            </tr>
                            <tr>
                                <th colspan="2">Fecha promesa</th>
                                <td class="mod_fechapromesa">-</td>
                            </tr>
                            <tr>
                                <th colspan="2">Fecha escritura</th>
                                <td class="mod_fechaescritura">-</td>
                            </tr>
                            
                        </table>
                    </div>
                    <div class="tab-pane" id="border-navs-profile" role="tabpanel">
                        <table class="table table-bordered table-sm t_negocio">

                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>

    </div>
</div>
<?php include('footer.php');?>

<script>
$("#Dashboards").addClass("show");
$("#menu_edificio").addClass("active");
$("#menu_Dashboards").addClass("active");
$("#menu_Dashboards").attr("aria-expanded", "true");  

var pisos = 0;
var unidades = 0;
var tipologias_array = [];
var fecha_inicio = '2000-01-01';

$(document).ready(function() {
    // crearTabla(pisos,unidades);
    //lista_proyecto('id_proyecto', parseInt($('#id_proy').val()));
    lista_empresa('id_empresa', 0);
    lista_estados('select_estados');

    $('#id_proyecto').change(function() {
        localStorage.setItem('id_proyecto', $('#id_proyecto').val());
        armar_tabla($('#id_proyecto').val());
    });

    $('#id_empresa').change(function() {
        localStorage.setItem('id_empresa', $('#id_empresa').val());
        $('#id_empresa_activa').val($('#id_empresa option:selected').val());
        lista_proyecto('id_proyecto', parseInt($('#id_proy').val()));
    });

    $(document).on('click', function (e) {
        if ($(e.target).closest(".checklist_linea").length === 0) {
            $('.checklist_linea').hide();
        }
    });
});
function filtrar(){
    var id_proyecto = $('#id_proyecto').val();
    armar_tabla(id_proyecto);
}
function set_filtro_fecha(id_proyecto_activo){
    
    //if(localStorage.getItem('rango_fecha')===null){
        var fechai_sep = fecha_inicio.split('-');
        var fecha_actual = new Date();
        var fechaf = fecha_actual.getDate()+'/'+(fecha_actual.getMonth() + 1)+'/'+fecha_actual.getFullYear();
        var fechai = fechai_sep[2]+'/'+fechai_sep[1]+'/'+fechai_sep[0];
        $('#rango_fecha').val(fechai+' a '+fechaf);
        localStorage.setItem('rango_fecha', fechai+' a '+fechaf);
    // }else{
    //     $('#rango_fecha').val(localStorage.getItem('rango_fecha'));
    // }
    // $('.input-daterange-datepicker').daterangepicker({
    //     buttonClasses: ['btn', 'btn-sm'],
    //     applyClass: 'btn-success',
    //     cancelClass: 'btn-default'
    // });

    armar_tabla(id_proyecto_activo);
}
function lista_proyecto(div, id_proyecto, id_empresa) {
    if (id_proyecto == '') {
        id_proyecto = 0;
    }
    id_empresa = $('#id_empresa_activa').val();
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
            //$("#" + div).select2();
            set_filtro_fecha(id_proyecto_activo);
        },
        function(resp) {
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'GET'
    );
}
function lista_estados(div) {
    var api = new Api('estado_unidad', 'ver_registros');
    var datos = {};
    datos.estado = 1;
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                for (var key in resp.registros) {
                    $("#" + div).append(
                        '<option value="' + resp.registros[key].id + '">' + resp.registros[key].nombre.toUpperCase() + "</option>"
                    );
                }
            }

            //$("#" + div).select2();
        },
        function(resp) {
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'GET'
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

                lista_proyecto('id_proyecto', '');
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

function cargar_unidades(id_proyecto) {

    localStorage.setItem('rango_fecha', $('#rango_fecha').val());

    var fechas = $('#rango_fecha').val().split(' a ');
    var f_i = fechas[0].split('/');
    var f_f = fechas[1].split('/');

    var fecha_i = new Date(f_i[2], (parseInt(f_i[1]) - 1), f_i[0]);
    var fecha_f = new Date(f_f[2], (parseInt(f_f[1]) - 1), f_f[0]);

    var total_unidades = 0;
    var promesas = 0;
    var disponibles = 0;
    var reservas = 0;
    var otros = 0;

    var num_locales=1;

    var uf_unidad_disponible = [];
    var uf_unidad_disponible_u = [];
    var uf_unidad_otro = [];
    var uf_unidad_otro_u = [];

    var uf_unidad_totales = 0;
    var uf_unidad_totales_disponible = 0;
    var uf_unidad_min_inmobiliario = 0;

    var api = new Api('unidad','ver_registros');

    var datos = {};
    datos.id_proyecto = id_proyecto;

    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {

                resp.registros.forEach(element => {

                    if(element.precio_minimo_inmobiliaria!=undefined)
                    uf_unidad_min_inmobiliario+= parseFloat(element.precio_minimo_inmobiliaria);


                    //console.log(element);
                    var html = '';

                    var tipologia = element.tipologia;
                    var tipo = element.tipo;
                    var texto_estado = element.estado_unidad.nombre;
                    var precio = element.precio_uf;
                    var fecha = '';
                    var piso = element.piso;
                    var numero = element.numero;
                    var numeto_depto = element.numeto_depto;
                    var estado_unidad_set = element.estado_unidad.id;

                    if(tipo=='Departamento' || tipo=='Local'){
                        total_unidades++;
                    }

                    if(uf_unidad_disponible[numero] === undefined){
                        uf_unidad_disponible[numero] = 0;
                        uf_unidad_disponible_u[numero] = 0;
                    }

                    if(uf_unidad_otro[numero] === undefined){
                        uf_unidad_otro[numero] = 0;
                        uf_unidad_otro_u[numero] = 0;
                    }
     
                    if(element.estado_unidad.id == 1) //DISPONIBLE
                    {
                        fecha = '';
                        if(tipo=='Departamento' || tipo=='Local'){
                            disponibles++;
                            uf_unidad_disponible[numero]+=parseFloat(element.uf_mt2);
                            uf_unidad_disponible_u[numero]+=1;
                        }

                        uf_unidad_totales_disponible+=parseFloat(precio); // X VENDER
                    }
                    else if(element.estado_unidad.id == 2) // RESERVA
                    {
                        if(element.fecha_reserva){
                            var f = element.fecha_reserva.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            //RESERVA
                            fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                            uf_unidad_totales+=parseFloat(precio); // VENDIDO
                            if(tipo=='Departamento' || tipo=='Local'){
                                reservas++;
                            }
                        }else{
                            //DISPONIBLE
                            fecha = '';
                            if(tipo=='Departamento' || tipo=='Local'){
                                disponibles++;
                                uf_unidad_disponible[numero]+=parseFloat(element.uf_mt2);
                                uf_unidad_disponible_u[numero]+=1;
                            }
                            uf_unidad_totales_disponible+=parseFloat(precio); // X VENDER
                            texto_estado='Disponible';
                            estado_unidad_set=1;
                        }  
                    }
                    else if(element.estado_unidad.id == 3) // PROMESADA
                    {
                        if(element.fecha_promesa){
                            var f = element.fecha_promesa.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            //PROMESA
                            fecha = 'Promesa:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                            if(tipo=='Departamento' || tipo=='Local'){
                                promesas++;

                                uf_unidad_otro[numero]+=parseFloat(element.uf_mt2);
                                uf_unidad_otro_u[numero]+=1;
                            }
                            uf_unidad_totales+=parseFloat(precio); // VENDIDO
                        }else{
                            if(element.fecha_reserva){
                                var f = element.fecha_reserva.split('-');
                            }else{
                                var f = ['0000','00','00'];
                            }
                            var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                            if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                                //RESERVA
                                fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                                uf_unidad_totales+=parseFloat(precio); // VENDIDO
                                if(tipo=='Departamento' || tipo=='Local'){
                                    reservas++;
                                }
                                texto_estado='Reservado';
                                estado_unidad_set=2;
                            }else{
                                //DISPONIBLE
                                fecha = '';
                                if(tipo=='Departamento' || tipo=='Local'){
                                    disponibles++;
                                    uf_unidad_disponible[numero]+=parseFloat(element.uf_mt2);
                                    uf_unidad_disponible_u[numero]+=1;
                                }
                                uf_unidad_totales_disponible+=parseFloat(precio); // X VENDER
                                texto_estado='Disponible';
                                estado_unidad_set=1;
                            }
                        }
                    }
                    else if(element.estado_unidad.id == 4) // ESCRITURADA
                    {
                        if(element.fecha_escritura){
                            var f = element.fecha_escritura.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            fecha = 'Escritura:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                            if(tipo=='Departamento' || tipo=='Local'){
                                promesas++;
                                uf_unidad_otro[numero]+=parseFloat(element.uf_mt2);
                                uf_unidad_otro_u[numero]+=1;
                            }
                            uf_unidad_totales+=parseFloat(precio); // VENDIDO
                        }else{
                            if(element.fecha_promesa){
                                var f = element.fecha_promesa.split('-');
                            }else{
                                var f = ['0000','00','00'];
                            }
    
                            var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                            if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                                //PROMESA
                                fecha = 'Promesa:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                                if(tipo=='Departamento' || tipo=='Local'){
                                    promesas++;
    
                                    uf_unidad_otro[numero]+=parseFloat(element.uf_mt2);
                                    uf_unidad_otro_u[numero]+=1;
                                }
                                uf_unidad_totales+=parseFloat(precio); // VENDIDO
                                texto_estado='Promesado';
                                estado_unidad_set=3;
                            }else{
                                if(element.fecha_reserva){
                                    var f = element.fecha_reserva.split('-');
                                }else{
                                    var f = ['0000','00','00'];
                                }
                                var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                                if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                                    //RESERVA
                                    fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                                    uf_unidad_totales+=parseFloat(precio); // VENDIDO
                                    if(tipo=='Departamento' || tipo=='Local'){
                                        reservas++;
                                    }
                                    texto_estado='Reservado';
                                    estado_unidad_set=2;
                                }else{
                                    //DISPONIBLE
                                    fecha = '';
                                    if(tipo=='Departamento' || tipo=='Local'){
                                        disponibles++;
                                        uf_unidad_disponible[numero]+=parseFloat(element.uf_mt2);
                                        uf_unidad_disponible_u[numero]+=1;
                                    }
                                    uf_unidad_totales_disponible+=parseFloat(precio); // X VENDER
                                    texto_estado='Disponible';
                                    estado_unidad_set=1;
                                }
                            }
                        }
                    }
                    else if(element.estado_unidad.id == 5) // RESERVA FIRMADA
                    {
                        if(element.fecha_reserva){
                            var f = element.fecha_reserva.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            //RESERVA
                            fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                            uf_unidad_totales+=parseFloat(precio); // VENDIDO
                            if(tipo=='Departamento' || tipo=='Local'){
                                reservas++;
                            }
                        }else{
                            //DISPONIBLE
                            fecha = '';
                            if(tipo=='Departamento' || tipo=='Local'){
                                disponibles++;
                                uf_unidad_disponible[numero]+=parseFloat(element.uf_mt2);
                                uf_unidad_disponible_u[numero]+=1;
                            }
                            uf_unidad_totales_disponible+=parseFloat(precio); // X VENDER
                            texto_estado='Disponible';
                            estado_unidad_set=1;
                        }
                    }
                    else if(element.estado_unidad.id == 6) //RESERVA APROBADA
                    {
                        if(element.fecha_reserva){
                            var f = element.fecha_reserva.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            //RESERVA
                            fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                            uf_unidad_totales+=parseFloat(precio); // VENDIDO
                            if(tipo=='Departamento' || tipo=='Local'){
                                reservas++;
                            }
                        }else{
                            //DISPONIBLE
                            fecha = '';
                            if(tipo=='Departamento' || tipo=='Local'){
                                disponibles++;
                                uf_unidad_disponible[numero]+=parseFloat(element.uf_mt2);
                                uf_unidad_disponible_u[numero]+=1;
                            }
                            uf_unidad_totales_disponible+=parseFloat(precio); // X VENDER
                            texto_estado='Disponible';
                            estado_unidad_set=1;
                        }
                    }
                    else if(element.estado_unidad.id == 7) // BLOQUEDO BROKER
                    {
                        if(element.fecha_reserva){
                            var f = element.fecha_reserva.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        fecha = 'Bloq. broker:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                        uf_unidad_totales_disponible+=parseFloat(precio); // X VENDER
                        if(tipo=='Departamento' || tipo=='Local'){
                            otros++;
                        }
                    }
                    else if(element.estado_unidad.id == 8) // PRE RESERVA
                    {
                        if(element.fecha_reserva){
                            var f = element.fecha_reserva.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        fecha = 'Pre-Res.:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                        uf_unidad_totales_disponible+=parseFloat(precio); // X VENDER
                        if(tipo=='Departamento' || tipo=='Local'){
                            otros++;
                        }
                    }
                    else if(element.estado_unidad.id == 9) // BLOQUEADO
                    {
                        if(element.fecha_reserva){
                            var f = element.fecha_reserva.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        fecha = 'Bloqueado:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                        uf_unidad_totales_disponible+=parseFloat(precio); // X VENDER
                        if(tipo=='Departamento' || tipo=='Local'){
                            otros++;
                        }
                    }
                    else
                    {
                        fecha = '';
                    }
  
                    /*
                    if(tipo=='Departamento' || tipo=='Local'){

                        if (texto_estado == 'Bloqueado Broker')
                            texto_estado = 'Bloq Broker';
                        if (texto_estado == 'Reserva Firmada')
                            texto_estado = 'Res Firmada';
                        if (texto_estado == 'Reserva Aprobada')
                            texto_estado = 'Res Aprobada';
                        
                        var onclick='onclick="mostrarModalInfo('+element.id+')"';

                        html = '<div class="d-flex flex-direction-column flex-wrap justify-content-around align-items-center mx-auto h100p pt5 pb5 box" style="min-height: 75px;" '+onclick+'>' +
                            '<div class=" text-left size9 fw-bold text-uppercase text-white">' + texto_estado + '</div>' +
                            '<div class=" text-right size9 fw-bold text-uppercase text-white">UF ' + formatoUF(precio) + ' </div>' +
                            '<div class=" text-left size9 fw-bold text-uppercase text-white">DPTO: ' + numeto_depto + '</div>' +
                            '<div class=" text-right size9 fw-bold text-uppercase text-white">' + fecha + '</div>' +
                            '</div>';



                        if ($('.ltipologia_' + numero).html() == '' && $.trim(tipo) != '') {
                            if (tipo == 'LOCAL' || tipo == 'Local'){
                                $('.ltipologia_' + numero).html('');
                            }else{
                                $('.ltipologia_' + numero).html('<b>' + tipologia + '</b>');
                            }
                        }   
                        if(tipo=='Local' || tipo=='LOCAL'){
                            piso=0;
                            numero=num_locales;
                            num_locales++;
                        }
                        

                        $('.caja_td_dashboard_' + piso + '_' + numero).html(html);

                        // 1	Disponible
                        // 2	Reservado
                        // 3	Promesado
                        // 4	Escriturada
                        // 5	Reserva Firmada
                        // 6	Reserva Aprobada
                        // 7	Bloqueado Broker
                        // 8	Pre-Reservado Broker
                        estado_style = ['','bg_disponible', 'bg_reservado', 'bg_promesado', 'bg_comprado', 'bg_reservado_firmada', 'bg_reservado_aprobada', 'bg_bloqueo_broker', 'bg_reserva_broker', 'bg_bloqueo_broker'];
                        $('.caja_td_dashboard_'+piso+'_'+numero).addClass(estado_style[element.estado_unidad.id]);
                        
                   }
                   */
                });

                var sum_ufmts_vendido=0;
                var contador = 0;
                uf_unidad_otro.forEach( (v1,key1) =>{
                    if(uf_unidad_otro_u[key1]==0){
                        //$('.lvendido_'+key1).html('0/'+uf_unidad_otro_u[key1]);
                        sum_ufmts_vendido+=0;
                    }else{
                        //$('.lvendido_'+key1).html((v1.toFixed(0)/uf_unidad_otro_u[key1]).toFixed(2)+'/'+uf_unidad_otro_u[key1]);
                        sum_ufmts_vendido+= parseFloat((v1.toFixed(0)/uf_unidad_otro_u[key1]).toFixed(2));
                        contador++;
                    }
                });
                if(contador==0){
                    $('.prom_vendido_m2').attr('data-target', 0);
                }else{
                    $('.prom_vendido_m2').attr('data-target', (sum_ufmts_vendido/contador).toFixed(2));
                }
                

                var sum_ufmts_disponible=0;
                var contador2 = 0;
                uf_unidad_disponible.forEach( (v2,key2) =>{
                    if(uf_unidad_disponible_u[key2]==0){
                        //$('.ldisponible_'+key2).html('0/'+uf_unidad_disponible_u[key2]);
                        sum_ufmts_disponible+=0;
                    }else{
                        //$('.ldisponible_'+key2).html((v2.toFixed(0)/uf_unidad_disponible_u[key2]).toFixed(2)+'/'+uf_unidad_disponible_u[key2]);
                        sum_ufmts_disponible+= parseFloat((v2.toFixed(0)/uf_unidad_disponible_u[key2]).toFixed(2));
                        contador2++;
                    }
                });
                if(contador2==0){
                    $('.prom_x_vender_m2').attr('data-target', 0);
                }else{
                    $('.prom_x_vender_m2').attr('data-target', (sum_ufmts_disponible/contador2).toFixed(2));
                }


                $('.valor_total_unidades').attr('data-target', total_unidades);
                // $('.porcentaje_total_unidades').html();
                $('.valor_promesas').attr('data-target', promesas);
                $('.porcentaje_promesas').html(((promesas * 100) / total_unidades).toFixed(2) + '%');

                $('.valor_disponibles').attr('data-target', disponibles);
                $('.porcentaje_disponibles').html(((disponibles * 100) / total_unidades).toFixed(2) + '%');

                $('.valor_reservas').attr('data-target', reservas);
                $('.porcentaje_reserva').html(((reservas * 100) / total_unidades).toFixed(2) + '%');

                $('.valor_otros').attr('data-target', otros);
                $('.porcentaje_otros').html(((otros * 100) / total_unidades).toFixed(2) + '%');

                //SEGUNDA CALUGAS
                if(uf_unidad_min_inmobiliario==0){
                    var rendimiento = 0;
                }else{
                    var rendimiento = ((((uf_unidad_totales+uf_unidad_totales_disponible)*100)/(uf_unidad_min_inmobiliario)).toFixed(2));
                }
                $('.porcentaje_cumplimiento').attr('data-target', rendimiento);

                $('.valor_total_unidad_fecha').attr('data-target', (uf_unidad_totales));
                $('.valor_total_salaventa').attr('data-target', (uf_unidad_totales_disponible));
                $('.venta_total_esperado').attr('data-target', ((uf_unidad_totales+uf_unidad_totales_disponible)));
                $('.valor_total_min_inmobiliario').attr('data-target', (uf_unidad_min_inmobiliario));
                $('.rendimiento').attr('data-target', (uf_unidad_totales+uf_unidad_totales_disponible - uf_unidad_min_inmobiliario));

                counter();
            } else {
                console.log('------------------------------------');
                console.log('unidades no encontradas');
                console.log('------------------------------------');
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

function armar_tabla(id_proyecto) {

    cargar_unidades(id_proyecto);

    var tipologias = [];
    var guias = [];
    var unidades_principales = [];
    var columnas = [];
    var piso_max = 1;
    var piso_min = 1;

    var api = new Api('unidad','ver_registros');

    var datos = {};
    datos.id_proyecto = id_proyecto;

    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {

                resp.registros.forEach(element => {
                    //console.log(element);

                    if(element.tipo=='Departamento' || element.tipo=='Local' || element.tipo=='Oficina'){
                        unidades_principales.push(element);
                        if(duplicado_tipologia(element, guias)==-1){
                            guias.push(element);
                        }

                        //PISO MAX Y MIN
                        if(piso_max<element.piso){
                            piso_max = element.piso;
                        }
                        if(piso_min>element.piso){
                            piso_min = element.piso;
                        }

                    }else{}
                });
                for(var i=0;i<guias.length;i++){
                    if($.inArray(guias[i].tipologia, tipologias)==-1){
                        tipologias.push(guias[i].tipologia);
                    }
                }
                
                tipologias.sort(function(a , b){
                    if(a == 'STUDIO') return -1;
                    if(b == 'STUDIO') return 1;
                    if(a > b) return 1;
                    if(a < b) return -1;
                    return 0;
                });
                //console.log(tipologias);
                //console.log(unidades_principales);


                var html = "<tr>";
                html += '<td class="px7 text-uppercase fw-normal size8" height="30">TIPOLOGÍA</td>';
                var html2 = "<tr>";
                html2 += '<td class="px7 text-uppercase fw-normal size8" height="30">SUPERFICIE APROX</td>';
                var html3 = "<tr>";
                html3 += '<td class="px7 text-uppercase fw-normal size8" height="30">ORIENTACIÓN</td>';
                var html4 = "<tr>";
                html4 += '<td class="px7 text-uppercase fw-normal size8" height="30">PISO/COLUMNA</td>';
                var html5 = "<tr>";
                html5 += '<td class="px7 text-uppercase fw-normal size8" height="30">P.VTA PROM. UF/m<sup>2</sup></td>';
                var html6 = "<tr>";
                html6 += '<td class="px7 text-uppercase fw-normal size8" height="30">P.LISTA PROM. UF/m<sup>2</sup></td>';

                tipologias_array=[];
                for(var i=0;i<tipologias.length;i++) {

                    tipologias_array.push({num:(i+1),tipologia:tipologias[i],check:1});

                    // SUPERFICIE APROX    
                    var guias_tipografia=[];
                    for (var j=0;j<guias.length;j++) {
                        if(tipologias[i]==guias[j].tipologia){
                            guias_tipografia.push(guias[j]);
                        }
                    }

                    guias_tipografia.sort(function(a , b){
                        var col_a = retorna_columna(a.numeto_depto);
                        var col_b = retorna_columna(b.numeto_depto);
                        if(col_a > col_b) return 1;
                        if(col_a < col_b) return -1;
                        return 0;
                    });
                    //console.log(tipologias[i]);
                    //console.log(guias_tipografia);

                    html += '<th class="px7 text-uppercase fw-normal size8 text-center col_all col_'+(i+1)+'" colspan="'+guias_tipografia.length+'">' +
                                '<b class="size12">'+tipologias[i]+'</b>' +
                            '</th>';
                    
                    
                    for (var j=0;j<guias_tipografia.length;j++) {
                        var columna = retorna_columna(guias_tipografia[j].numeto_depto);
                        html2 += '<td class="px7 fw-normal size8 text-center col_all col_'+(i+1)+'">' +
                                    '<b class="size12 text-nowrap">'+guias_tipografia[j].sup_util+' m<sup>2</sup></b>' +
                                '</td>';
                        html3 += '<td class="px7 text-uppercase fw-normal size8 text-center col_all col_'+(i+1)+'">' +
                                    '<b class="size12 text-nowrap">'+guias_tipografia[j].orientacion+'</b>' +
                                '</td>';
                        html4 += '<td class="px7 text-uppercase fw-normal size8 text-center col_all col_'+(i+1)+'">' +
                                    '<b class="size12 text-nowrap">'+columna+'</b>' +
                                '</td>';
                        html5 += '<td class="px7 text-uppercase fw-normal size8 text-center col_all col_'+(i+1)+'">' +
                                    '<b class="size12 text-nowrap">'+p_vta_prom(tipologias[i], guias_tipografia[j].sup_util, guias_tipografia[j].orientacion, columna, unidades_principales)+'</b>' +
                                '</td>';
                        html6 += '<td class="px7 text-uppercase fw-normal size8 text-center col_all col_'+(i+1)+'">' +
                                    '<b class="size12 text-nowrap">'+p_lista_prom(tipologias[i], guias_tipografia[j].sup_util, guias_tipografia[j].orientacion, columna, unidades_principales)+'</b>' +
                                '</td>';
                    }
                           
                }
                html += "</tr>"; 
                html2 += "</tr>"; 
                html3 += "</tr>"; 
                html4 += "</tr>"; 
                html5 += "</tr>"; 
                html6 += "</tr>"; 

                var cabecera = html+html2+html3+html4+html5+html6;
                $("#cabecera_tabla_dashboard").html(cabecera);
                html='';
                

                //console.log(guias_tipografia);
                //console.log(piso_max);
                //console.log(piso_min);
                var html7='';
                // for(var x=piso_min;x<=piso_max;x++){
                for(var x=piso_max;x>=piso_min;x--){
                //for(var i = pisos; i > 0; i--) {
                    html7 += "<tr>";
                    html7 += '<td class="px7 text-uppercase fw-normal size12 text-center"><b>'+x+'<b/></td>';

                    for(var i=0;i<tipologias.length;i++) {
                        // SUPERFICIE APROX    
                        var guias_tipografia=[];
                        for (var j=0;j<guias.length;j++) {
                            if(tipologias[i]==guias[j].tipologia){
                                guias_tipografia.push(guias[j]);
                            }
                        }

                        guias_tipografia.sort(function(a , b){
                            var col_a = retorna_columna(a.numeto_depto);
                            var col_b = retorna_columna(b.numeto_depto);
                            if(col_a > col_b) return 1;
                            if(col_a < col_b) return -1;
                            return 0;
                        });
                        for (var j=0;j<guias_tipografia.length;j++) {
                            var columna = retorna_columna(guias_tipografia[j].numeto_depto);

                            html7 += '<td class="pl0 pr0 pt0 pb0 col_all col_'+(i+1)+'">'+get_unidades_filter(tipologias[i], guias_tipografia[j].sup_util, guias_tipografia[j].orientacion, columna, x, unidades_principales)+'</td>';
                        }
                    }
                    html7 += "</tr>"; 
                }


                //html += html2+html3+html4+html5+html6+html7;
                html += html7;
                $('#tbody_tabla_dashboard2').html(html);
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
function get_unidades_filter(tipologia, sup_util, orientacion, columna, piso, unidades){
    var estado_style = ['','bg_disponible', 'bg_reservado', 'bg_promesado', 'bg_comprado', 'bg_reservado_firmada', 'bg_reservado_aprobada', 'bg_bloqueo_broker', 'bg_reserva_broker', 'bg_bloqueo_broker'];
    var html = '';
    var fecha = '';

    var fechas = $('#rango_fecha').val().split(' a ');
    var f_i = fechas[0].split('/');
    var f_f = fechas[1].split('/');

    var fecha_i = new Date(f_i[2], (parseInt(f_i[1]) - 1), f_i[0]);
    var fecha_f = new Date(f_f[2], (parseInt(f_f[1]) - 1), f_f[0]);

    for(var i=0;i<unidades.length;i++){
        if((tipologia == unidades[i].tipologia) && (sup_util == unidades[i].sup_util) && (orientacion == unidades[i].orientacion) && (columna == retorna_columna(unidades[i].numeto_depto)) && (piso == unidades[i].piso)){
            var texto_estado = unidades[i].estado_unidad.nombre;
            var estado_unidad_set=unidades[i].estado_unidad.id;

            switch(unidades[i].estado_unidad.id){
                case 2:
                    if(unidades[i].fecha_reserva){
                        var f = unidades[i].fecha_reserva.split('-');
                    }else{
                        var f = ['0000','00','00'];
                    }

                    var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                    if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                        //RESERVA
                        fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                    }else{
                        //DISPONIBLE
                        fecha = '';
                        texto_estado='Disponible';
                        estado_unidad_set=1;
                    }

                break;
                case 3:
                    if(unidades[i].fecha_promesa){
                        var f = unidades[i].fecha_promesa.split('-');
                    }else{
                        var f = ['0000','00','00'];
                    }
                    
                    var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                    if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                        //PROMESADO
                        fecha = 'Promesa:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                    }else{
                        if(unidades[i].fecha_reserva){
                            var f = unidades[i].fecha_reserva.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            //RESERVA
                            fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                            texto_estado='Reservado';
                            estado_unidad_set=2;
                        }else{
                            //DISPONIBLE
                            fecha = '';
                            texto_estado='Disponible';
                            estado_unidad_set=1;
                        }
                    }
                break;
                case 4:
                    if(unidades[i].fecha_escritura){
                        var f = unidades[i].fecha_escritura.split('-');
                    }else{
                        var f = ['0000','00','00'];
                    }
                    
                    var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                    if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                        //ESCRITURADO
                        fecha = 'Escritura:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                    }else{
                        if(unidades[i].fecha_promesa){
                            var f = unidades[i].fecha_promesa.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            //PROMESADO
                            fecha = 'Promesa:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                            texto_estado='Promesado';
                            estado_unidad_set=3;
                        }else{
                            if(unidades[i].fecha_reserva){
                                var f = unidades[i].fecha_reserva.split('-');
                            }else{
                                var f = ['0000','00','00'];
                            }
                            var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                            if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                                //RESERVA
                                fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                                texto_estado='Reservado';
                                estado_unidad_set=2;
                            }else{
                                //DISPONIBLE
                                fecha = '';
                                texto_estado='Disponible';
                                estado_unidad_set=1;
                            }
                        }
                    }
                break;
                case 5:
                    if(unidades[i].fecha_reserva){
                        var f = unidades[i].fecha_reserva.split('-');
                    }else{
                        var f = ['0000','00','00'];
                    }
                    var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                    if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                        //RESERVA
                        fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                    }else{
                        //DISPONIBLE
                        fecha = '';
                        texto_estado='Disponible';
                        estado_unidad_set=1;
                    }
                break;
                case 6:
                    if(unidades[i].fecha_reserva){
                        var f = unidades[i].fecha_reserva.split('-');
                    }else{
                        var f = ['0000','00','00'];
                    }
                    var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                    if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                        //RESERVA
                        fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                    }else{
                        //DISPONIBLE
                        fecha = '';
                        texto_estado='Disponible';
                        estado_unidad_set=1;
                    }
                break;
                case 7:// BLOQUEDO BROKER
                    if(unidades[i].fecha_reserva){
                        var f = unidades[i].fecha_reserva.split('-');
                    }else{
                        var f = ['0000','00','00'];
                    }
                    fecha = 'Bloq. broker:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                break;
                case 8:// Pre-Reservado Broker
                    if(unidades[i].fecha_reserva){
                        var f = unidades[i].fecha_reserva.split('-');
                    }else{
                        var f = ['0000','00','00'];
                    }
                    fecha = 'Pre-Res broker:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                break;
                case 9:// BLOQUEADO
                    if(unidades[i].fecha_reserva){
                        var f = unidades[i].fecha_reserva.split('-');
                    }else{
                        var f = ['0000','00','00'];
                    }
                    fecha = 'Bloqueado:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                break;
                default:
                    fecha = '';
                break;
            }

            
            if (texto_estado == 'Bloqueado Broker')
                texto_estado = 'Bloq Broker';
            if (texto_estado == 'Reserva Firmada')
                texto_estado = 'Res Firmada';
            if (texto_estado == 'Reserva Aprobada')
                texto_estado = 'Res Aprobada';
            if (texto_estado == 'Pre-Reservado Broker')
                texto_estado = 'Pre-Res Broker';

            switch(unidades[i].tipo){
                case 'Departamento':
                    var txt_tipo = 'DPTO';
                break;
                case 'Local':
                    var txt_tipo = 'LOCAL';
                break;
                case 'Oficina':
                    var txt_tipo = 'OFICINA';
                break;
                default:
                    var txt_tipo = 'DPTO';
                break;
            }

            if(unidades[i].bloqueo_sincro==1){
                var precio_cambiado = 'precio_cambiado';
            }else{
                var precio_cambiado = '';
            }

            if(unidades[i].brokers.length>0){
                var triangulo = '<div class="triangulo"></div>';
            }else{
                var triangulo = '';
            }

            var icono='';
            if(unidades[i].estado_unidad.id==1){
                icono = '<img class="mb-2 d-block" src="images/puerta_abierta.svg">';
            }else{
                if((unidades[i].estado_unidad.id==9)||(unidades[i].estado_unidad.id==7)){
                    icono = '<img class="mb-2 d-block" src="images/candado.svg">';
                }else{
                    icono = '<img class="mb-2 d-block" src="images/puerta_cerrada.svg">';
                }
            }

            html += '<div class="'+estado_style[estado_unidad_set]+' relative box_unidad box_unidad_'+unidades[i].id+' '+precio_cambiado+'" onclick="mostrarModalInfo('+unidades[i].id+')">' +
                        icono+
                        '<p class="size9 fw-bold text-uppercase text-white lh1 mb0">' + unidades[i].numeto_depto + '</p>' +
                        '<p class="size9 fw-bold text-uppercase text-white lh1 mb0">' + texto_estado + '</p>' +
                        '<p class="size9 fw-bold text-uppercase text-white lh1 mb0">UF ' + formatoUF(unidades[i].precio_uf) + ' </p>' +
                        '<p class="size9 fw-bold text-uppercase text-white lh1 mb0">' + fecha + '</p>' +
                        triangulo+
                    '</div>';
        }
    }
    return html;
}
function duplicado_tipologia(obj_tipologia, array_tipologias){
    for(var i=0;i<array_tipologias.length;i++){
        if((obj_tipologia.tipologia == array_tipologias[i].tipologia) && (obj_tipologia.sup_util == array_tipologias[i].sup_util) && (obj_tipologia.orientacion == array_tipologias[i].orientacion) && (retorna_columna(obj_tipologia.numeto_depto) == retorna_columna(array_tipologias[i].numeto_depto))){
            return i;
        }
    }
    return -1;
}
function retorna_columna(num){
    var sep = num.toString().split('')
    switch(num.toString().length){
        case 1:
            return num;
        break;
        case 2:
            return parseInt(sep[1]);
        break;
        case 3:
            return parseInt( sep[1].toString() + sep[2].toString() );
        break;
        case 4:
            return parseInt( sep[2].toString() + sep[3].toString() );
        break;
        default:
            return num;
        break;
    }
}
function p_vta_prom(tipologia, sup_util, orientacion, columna, unidades){
    var sum_vta = 0;
    var cantidad = 0;
    for(var i=0;i<unidades.length;i++){
        if(unidades[i].estado_unidad.id==3 || unidades[i].estado_unidad.id==4 || unidades[i].estado_unidad.id==5 || unidades[i].estado_unidad.id==6){
            if((tipologia == unidades[i].tipologia) && (sup_util == unidades[i].sup_util) && (orientacion == unidades[i].orientacion) && (columna == retorna_columna(unidades[i].numeto_depto))){
                cantidad++;
                sum_vta+=parseFloat(unidades[i].uf_mt2);
            }
        }
    }
    if(cantidad==0){
        return '0 / 0';
    }else{
        var prom = sum_vta/cantidad;
        return Number.parseFloat(prom).toFixed(0) + '/' + cantidad;
    }
}
function p_lista_prom(tipologia, sup_util, orientacion, columna, unidades){
    var sum_vta = 0;
    var cantidad = 0;
    for(var i=0;i<unidades.length;i++){
        if(unidades[i].estado_unidad.id==1){
            if((tipologia == unidades[i].tipologia) && (sup_util == unidades[i].sup_util) && (orientacion == unidades[i].orientacion) && (columna == retorna_columna(unidades[i].numeto_depto))){
                cantidad++;
                sum_vta+=parseFloat(unidades[i].uf_mt2);
            }
        }
    }
    if(cantidad==0){
        return '0 / 0';
    }else{
        var prom = sum_vta/cantidad;
        return Number.parseFloat(prom).toFixed(0) + '/' + cantidad;
    }
}

function format_fecha(fecha){
    if(fecha=='0000-00-00'){
        return '-';
    }else{
        var sep = fecha.split('-');
        return sep[2]+'/'+sep[1]+'/'+sep[0];
    }
}
function mostrarModalInfo(id_unidad){
    var api = new Api('unidad','ver_registro');

    var datos = {};
    datos.id = id_unidad;
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {

                var fechas = $('#rango_fecha').val().split(' a ');
                var f_i = fechas[0].split('/');
                var f_f = fechas[1].split('/');

                var fecha_i = new Date(f_i[2], (parseInt(f_i[1]) - 1), f_i[0]);
                var fecha_f = new Date(f_f[2], (parseInt(f_f[1]) - 1), f_f[0]);

                var precio_uf = resp.registros.precio_uf;
                var estado_texto = resp.registros.estado_texto;
                var fecha_reserva = resp.registros.fecha_reserva;
                var fecha_promesa = resp.registros.fecha_promesa;
                var fecha_escritura = resp.registros.fecha_escritura;

                //console.log(resp.registros);

                switch(resp.registros.estado_unidad.id){
                    case 1://DISPONIBLE
                        precio_uf = resp.registros.precio_minimo_inmobiliaria;
                        fecha_reserva = '0000-00-00';
                        fecha_promesa = '0000-00-00';
                        fecha_escritura = '0000-00-00';
                    break;
                    case 2://RESERVA
                    
                        if(resp.registros.fecha_reserva){
                            var f = resp.registros.fecha_reserva.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            estado_texto = resp.registros.estado_texto;
                            precio_uf = resp.registros.precio_uf;
                            fecha_promesa = '0000-00-00';
                            fecha_escritura = '0000-00-00';
                        }else{
                            //DISPONIBLE
                            estado_texto = 'Disponible';
                            precio_uf = resp.registros.precio_minimo_inmobiliaria;
                            resp.negocio = [];
                            fecha_reserva = '0000-00-00';
                            fecha_promesa = '0000-00-00';
                            fecha_escritura = '0000-00-00';
                        }
                    break;
                    case 3://PROMESADA

                        if(resp.registros.fecha_promesa){
                            var f = resp.registros.fecha_promesa.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            estado_texto = resp.registros.estado_texto;
                            precio_uf = resp.registros.precio_uf;
                            fecha_escritura = '0000-00-00';
                        }else{
                            //RESERVA
                            if(resp.registros.fecha_reserva){
                                var f = resp.registros.fecha_reserva.split('-');
                            }else{
                                var f = ['0000','00','00'];
                            }
                            var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                            if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                                estado_texto = 'Reservado';
                                precio_uf = resp.registros.precio_uf;
                                fecha_promesa = '0000-00-00';
                                fecha_escritura = '0000-00-00';
                            }else{
                                //DISPONIBLE
                                estado_texto = 'Disponible';
                                precio_uf = resp.registros.precio_minimo_inmobiliaria;
                                resp.negocio = [];
                                fecha_reserva = '0000-00-00';
                                fecha_promesa = '0000-00-00';
                                fecha_escritura = '0000-00-00';
                            }
                        }

                    break;
                    case 4://ESCRITURADA
                        if(resp.registros.fecha_escritura){
                            var f = resp.registros.fecha_escritura.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            estado_texto = resp.registros.estado_texto;
                            precio_uf = resp.registros.precio_uf;
                        }else{
                            //PROMESADO
                            if(resp.registros.fecha_promesa){
                                var f = resp.registros.fecha_promesa.split('-');
                            }else{
                                var f = ['0000','00','00'];
                            }
                            var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                            if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                                estado_texto = 'Promesado';
                                precio_uf = resp.registros.precio_uf;
                                fecha_escritura = '0000-00-00';
                            }else{
                                //RESERVA
                                if(resp.registros.fecha_reserva){
                                    var f = resp.registros.fecha_reserva.split('-');
                                }else{
                                    var f = ['0000','00','00'];
                                }
                                var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                                if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                                    estado_texto = 'Reservado';
                                    precio_uf = resp.registros.precio_uf;
                                    fecha_promesa = '0000-00-00';
                                    fecha_escritura = '0000-00-00';
                                }else{
                                    //DISPONIBLE
                                    estado_texto = 'Disponible';
                                    precio_uf = resp.registros.precio_minimo_inmobiliaria;
                                    resp.negocio = [];
                                    fecha_reserva = '0000-00-00';
                                    fecha_promesa = '0000-00-00';
                                    fecha_escritura = '0000-00-00';
                                }
                            }
                        }
                    break;
                    case 5://RESERVA FIRMADA
                        if(resp.registros.fecha_reserva){
                            var f = resp.registros.fecha_reserva.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            estado_texto = resp.registros.estado_texto;
                            precio_uf = resp.registros.precio_uf;
                            fecha_promesa = '0000-00-00';
                            fecha_escritura = '0000-00-00';
                        }else{
                            //DISPONIBLE
                            estado_texto = 'Disponible';
                            precio_uf = resp.registros.precio_minimo_inmobiliaria;
                            resp.negocio = [];
                            fecha_reserva = '0000-00-00';
                            fecha_promesa = '0000-00-00';
                            fecha_escritura = '0000-00-00';
                        }
                    break;
                    case 6://RESERVA APROBADA
                        if(resp.registros.fecha_reserva){
                            var f = resp.registros.fecha_reserva.split('-');
                        }else{
                            var f = ['0000','00','00'];
                        }
                        var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                        if((fecha_check>=fecha_i) && (fecha_check<=fecha_f)){
                            estado_texto = resp.registros.estado_texto;
                            precio_uf = resp.registros.precio_uf;
                            fecha_promesa = '0000-00-00';
                            fecha_escritura = '0000-00-00';
                        }else{
                            //DISPONIBLE
                            estado_texto = 'Disponible';
                            precio_uf = resp.registros.precio_minimo_inmobiliaria;
                            resp.negocio = [];
                            fecha_reserva = '0000-00-00';
                            fecha_promesa = '0000-00-00';
                            fecha_escritura = '0000-00-00';
                        }
                    break;
                    case 7://BLOQUEDO BROKER

                    break;
                    case 8://PRE RESERVA

                    break;
                    case 9://BLOQUEADO

                    break;
                }

                $('.mod_preciolista').html('UF ' + formatoUF(parseFloat(resp.registros.precio_lista)));                    
                // $('.mod_preciolistaoriginal').html('UF ' + formatoUF(parseFloat(resp.registros.precio_lista_original)));                    
                $('.mod_precioinmobiliaria').html('UF ' + formatoUF(parseFloat(resp.registros.precio_inmobiliaria)));
                $('.mod_preciomininmobiliaria').html('UF ' + formatoUF(parseFloat(resp.registros.precio_minimo_inmobiliaria)));                    
                  

                $('#precioinmobi_sim').val((parseFloat(resp.registros.precio_inmobiliaria)));
                $('#preciomininmobi_sim').val((parseFloat(resp.registros.precio_minimo_inmobiliaria)));
                $('#idunidad_sim').val(id_unidad);

                $('#menu_mod li a').eq(0).trigger('click');
                $('.mod_tipo').html(resp.registros.tipo);
                $('.mod_numero').html(resp.registros.numeto_depto);                    
                $('.mod_tipologia').html(resp.registros.tipologia);                    
                $('.mod_orientacion').html(resp.registros.orientacion);                    
                $('.mod_estado').html(estado_texto);                    
                $('.mod_ufmt2').html(resp.registros.uf_mt2);   
                $('.mod_supazotea').html(resp.registros.sup_azotea);
                $('.mod_supinterior').html(resp.registros.sup_interio);         
                $('.mod_supjardin').html(resp.registros.sup_jardin);   
                $('.mod_suploggia').html(resp.registros.sup_loggia);    
                $('.mod_supterraza').html(resp.registros.sup_terraza);     
                $('.mod_suptotal').html(resp.registros.sup_total);
                $('.mod_suputil').html(resp.registros.sup_util);                    
                // $('.mod_24d').html(resp.registros.vta_financ_24d);      
                $('.mod_fechareserva').html(format_fecha(fecha_reserva));                    
                $('.mod_fechapromesa').html(format_fecha(fecha_promesa));                    
                $('.mod_fechaescritura').html(format_fecha(fecha_escritura));

                var html='';
                var precio_total_inmobiliario = 0;
                var precio_total_venta = 0;

                if(resp.registros.detalle_reserva){
                    html+='<thead>'+
                                '<tr>'+
                                    '<th>Unidad</th>'+
                                    '<th>Precio</th>'+
                                    '<th>Descuento</th>'+
                                    '<th>Promoción</th>'+
                                    '<th>Precio Venta</th>'+
                                '</tr>'+
                            '</thead>'+
                            '<tbody>';

                    var dscto_promo = 0;        
                    for(var i=0;i<resp.registros.reserva[0].reserva_promocion.length;i++){
                        dscto_promo+= resp.registros.reserva[0].reserva_promocion[i].porcentaje_dscto_promocion;
                    }

                    for(var i=0;i<resp.registros.reserva[0].detalle_reserva.length;i++){
                        if((resp.registros.reserva[0].detalle_reserva[i].tipo_unidad=='Departamento')||(resp.registros.reserva[0].detalle_reserva[i].tipo_unidad=='Local')){
                            var dscto_promo_text = dscto_promo+'%';
                            var dscto_aplicado = parseFloat(resp.registros.reserva[0].detalle_reserva[i].descuento_detalle_reserva) + dscto_promo;
                        }else{
                            var dscto_aplicado = parseFloat(resp.registros.reserva[0].detalle_reserva[i].descuento_detalle_reserva);
                            var dscto_promo_text = '';
                        }
                        var dscto_num = Math.round((parseFloat(resp.registros.reserva[0].detalle_reserva[i].precio_detalle_reserva) * dscto_aplicado)/100);
				        var total = resp.registros.reserva[0].detalle_reserva[i].precio_detalle_reserva - dscto_num;

                        html+='<tr>'+
                                    '<td>'+resp.registros.reserva[0].detalle_reserva[i].tipo_unidad+' '+resp.registros.reserva[0].detalle_reserva[i].nombre_unidad+'</td>'+
                                    '<td>UF '+formatoUF(parseFloat(resp.registros.reserva[0].detalle_reserva[i].precio_detalle_reserva))+'</td>'+
                                    '<td>'+resp.registros.reserva[0].detalle_reserva[i].descuento_detalle_reserva+'%</td>'+
                                    '<td>'+dscto_promo_text+'</td>'+
                                    '<td>UF ' + formatoUF(parseFloat(total))+'</td>'+
                                '</tr>';
                        precio_total_venta += parseFloat(total);
                    }        
                    html+='<tr>'+
                                '<th colspan="4">Total</th>'+
                                '<th>UF ' + formatoUF(parseFloat(precio_total_venta))+'</th>'+
                            '</tr>';
                    html+='</tbody>'; 
                    
                }else{
                    html+='<thead>'+
                                '<tr>'+
                                    '<th>Tipo</th>'+
                                    '<th>Unidad</th>'+
                                    '<th>Precio min. inmobiliario</th>'+
                                    '<th>Precio Venta</th>'+
                                '</tr>'+
                            '</thead>'+
                            '<tbody>';
                    if(resp.negocio.length==0){
                        html+='<tr>'+
                                '<td>-</td>'+
                                '<td>-</td>'+
                                '<td>-</td>'+
                                '<td>-</td>'+
                            '</tr>';
                    }else{
                        for(var i=0;i<resp.negocio.length;i++){
                            html+='<tr>'+
                                    '<td>'+resp.negocio[i].tipo+'</td>'+
                                    '<td>'+resp.negocio[i].numeto_depto+'</td>'+
                                    '<td>'+'UF ' + formatoUF(parseFloat(resp.negocio[i].precio_minimo_inmobiliaria))+'</td>'+
                                    '<td>'+'UF ' + formatoUF(parseFloat(resp.negocio[i].precio_uf))+'</td>'+
                                '</tr>';

                            precio_total_inmobiliario += parseFloat(resp.negocio[i].precio_minimo_inmobiliaria);
                            precio_total_venta += parseFloat(resp.negocio[i].precio_uf);
                        }
                    }
                    html+='<tr>'+
                                '<th colspan="2">Total</th>'+
                                '<th>'+'UF ' + formatoUF(parseFloat(precio_total_inmobiliario))+'</th>'+
                                '<th>'+'UF ' + formatoUF(parseFloat(precio_total_venta))+'</th>'+
                            '</tr>';
                    html+='</tbody>';        
                }
                $('.t_negocio').html(html);

                $('.mod_preciouf').html('UF ' + formatoUF(parseFloat(precio_uf)));

                $('#precioListaModal').modal('show');
            }
        }
    );
    
}
function changeEstados() {

    var estado = parseInt($("#select_estados").val());
    var clase = "";

    if (estado == 0) {

        $('.caja_td_dashboard').show();

    } else {
        // 1	Disponible
        // 2	Reservado
        // 3	Promesado
        // 4	Escriturada
        // 5	Reserva Firmada
        // 6	Reserva Aprobada
        // 7	Bloqueado Broker
        // 8	Pre-Reservado Broker

        switch (estado) {

            case 1:
                clase = "bg_disponible";
                break;
            case 2:
                clase = "bg_reservado";
                break;
            case 3:
                clase = "bg_promesado";
                break;
            case 4:
                clase = "bg_comprado";
                break;
            case 5:
                clase = "bg_reservado_firmada";
                break;
            case 6:
                clase = "bg_reservado_aprobada";
                break;
            case 7:
                clase = "bg_bloqueo_broker";
                break;
            case 8:
                clase = "bg_reserva_broker";
                break;
        }




        $('.caja_td_dashboard').hide();
        $('.' + clase).show();



    }
}
function formatoUF(monto) {
    //console.log(parseFloat(moneda).toFixed(2).replace('.', ",").replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1."));
    return parseFloat(monto).toFixed(0).replace('.', ",").replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1.");
}
function exportar(){
    
    var id_empresa = $('#id_empresa').val();
	var id_proyecto = $('#id_proyecto').val();
	var estados = $('#select_estados').val();

	var params= '&nombre=Cotizaciones'+
				'&id_empresa='+id_empresa+
				'&id_proyecto='+id_proyecto+
				'&estados='+estados;
	window.open("lib/exportar.php?excel=unidad"+params);
}
function open_filtrar_porlinea(){
    var html='';
    var chekiados=0;
    for(var i=0;i<tipologias_array.length;i++){
        if(tipologias_array[i].check==1){
            var checked = 'checked';
            chekiados++;
        }else{
            var checked = '';
        }
        html+='<li><div class="checkbox">'+
                    '<input id="checkbox'+tipologias_array[i].num+'" value="'+tipologias_array[i].num+'" class="checkbox_porlinea" type="checkbox" '+checked+'>'+
                    '<label for="checkbox'+tipologias_array[i].num+'">'+tipologias_array[i].tipologia+' </label>'+
                '</div></li>';
    }
    if(chekiados==tipologias_array.length){
        var checked = 'checked';
    }else{
        var checked = '';
    }
    var todos='<li><div class="checkbox">'+
                '<input id="checkboxall" value="all" type="checkbox" class="checkbox_porlinea_all" '+checked+'>'+
                '<label for="checkboxall">Todos</label>'+
              '</div></li>';
    $('.opts_filter_porlinea').html(todos+html);
    setTimeout(function(){
        $('.checklist_linea').toggle(100);
    },100);

    $('.checkbox_porlinea_all').change(function(){
        if($('.checkbox_porlinea_all').is(':checked')){
            $(".checkbox_porlinea").prop('checked', true);
        }else{
            $(".checkbox_porlinea").prop('checked', false);
        }
    });
}
function filtrar_porlinea(){
    $('.col_all').hide();
    for(var i=0;i<tipologias_array.length;i++){
        tipologias_array[i].check=0;
    }

    $('.checkbox_porlinea:checked').each(function() {
        tipologias_array[this.value-1].check=1;
        $('.col_'+(this.value)).show();
    });
    $('.checklist_linea').hide();
}
function reset_date(){
    // var fechai_sep = fecha_inicio.split('-');
    // var fecha_actual = new Date();
    // var fechaf = fecha_actual.getDate()+'/'+(fecha_actual.getMonth() + 1)+'/'+fecha_actual.getFullYear();
    // var fechai = fechai_sep[2]+'/'+fechai_sep[1]+'/'+fechai_sep[0];
    // //$('#rango_fecha').val(fechai+' - '+fechaf);
    // $('.input-daterange-datepicker').daterangepicker({ startDate: fechai, endDate: fechaf });
    // localStorage.setItem('rango_fecha', fechai+' - '+fechaf);

    vista('vista_dashboard2');

    $('.input-daterange-datepicker').daterangepicker({
        buttonClasses: ['btn', 'btn-sm'],
        applyClass: 'btn-success',
        cancelClass: 'btn-default'
    });

    // setTimeout(function(){
    //     $('.cancelBtn').trigger('click');
    // },100);
}

function open_edit_min_inmobiliario(){
    var precio_minimo_inmobiliaria_actual = $('#preciomininmobi_sim').val();
    $('.mod_preciomininmobiliaria').html('<div class="input-group input-group-sm">'+
                                            '<input type="number" id="edit_temp_min_inmb" class="form-control" value="'+precio_minimo_inmobiliaria_actual+'">'+
                                            '<button type="button" class="btn btn-info" onclick="guardar_min_inmob()"><i class="ri-save-3-line"></i></button>'+
                                            '<button type="button" class="btn btn-danger" onclick="cancelar_min_inmob()"><i class="ri-close-line"></i></button>'+
                                        '</div>');
}
function guardar_min_inmob(){
    var id_unidad = $('#idunidad_sim').val();
    var precio_minimo_inmobiliaria_nuevo = parseFloat($('#edit_temp_min_inmb').val());
    if(precio_minimo_inmobiliaria_nuevo>0){
        var datos = {};
        datos.id = id_unidad;
        datos.precio_minimo_inmobiliaria = precio_minimo_inmobiliaria_nuevo;
        var api = new Api("unidad", "cambiar_precio_min_inmobiliario");
        api.request(
            datos,
            function (resp) {
                if(resp.estado == 1){
                    $('.mod_preciomininmobiliaria').html('UF ' + formatoUF(parseFloat(precio_minimo_inmobiliaria_nuevo)));
                    msg('Cambio de precio','Cambiado correctamente.','success');
                    filtrar();
                    mostrarModalInfo(id_unidad);
                }else{
                    msg('Cambio de precio','Se presento una falla, intente nuevamente','error');
                }
            },
            function (resp) { 
                //console.log(resp); 
            },
            "POST"
        );
    }else{
        msg('Validación','Debe ingresar un valor numérico válido.','error');
    }

}
function cancelar_min_inmob(){
    var precio_minimo_inmobiliaria_actual = $('#preciomininmobi_sim').val();
    $('.mod_preciomininmobiliaria').html('UF ' + formatoUF(parseFloat(precio_minimo_inmobiliaria_actual)));
}

function filtrar_precio_manual(num){
    $('#precio_manual_0').removeClass('btn-outline');
    $('#precio_manual_1').removeClass('btn-outline');
    if(num==1){
        $('.box_unidad').hide();
        $('.precio_cambiado').fadeIn(200);
        $('#precio_manual_0').addClass('btn-outline');
    }else{
        $('.box_unidad').show();
        $('#precio_manual_1').addClass('btn-outline');
    }
    
}
</script>