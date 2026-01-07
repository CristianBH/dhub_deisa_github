<?php include('header.php');?>
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Proyecto</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Informe de ventas</a></li>
                            <li class="breadcrumb-item active">Proyecto</li>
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
                                        <!-- <select class="form-select" id="periodo">
                                            <option value="">Periodo</option>
                                        </select> -->

                                        <input id="periodo" type="text" class="form-control month_picker">
                                    </div>
                                </div>

                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card card-height-100">
                    <div class="card-header align-items-center d-flex">
                        <h4 id="titulo_caja" class="card-title mb-0 flex-grow-1"></h4>
                    </div>
                    <div class="card-header p-0 border-0 bg-light-subtle">
                        <div class="row g-0 text-center">

                            <div class="col-6">
                                <div class="p-3 border border-dashed border-start-0">
                                    <h5 id="inicio_venta" class="mb-1">
                                        <div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>
                                    </h5>
                                    <p class="text-muted mb-0">Inicio ventas</p>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="p-3 border border-dashed border-start-0">
                                    <h5 id="fecha_inicio_escritura" class="mb-1">
                                        <div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>
                                    </h5>
                                    <p class="text-muted mb-0">Fecha inicio escrituras</p>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="p-3 border border-dashed border-start-0">
                                    <h5 id="fecha_termino_venta" class="mb-1">
                                        <div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>
                                    </h5>
                                    <p class="text-muted mb-0">Fecha término venta</p>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="p-3 border border-dashed border-start-0">
                                    <h5 id="meses_venta_5_proyeccion" class="mb-1">
                                        <div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>
                                    </h5>
                                    <p class="text-muted mb-0">Meses venta (proyección)</p>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="p-3 border border-dashed border-start-0">
                                    <h5 id="vv_salida_3m" class="mb-1 text-uppercase">
                                        <div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>
                                    </h5>
                                    <div class="row">
                                        <div class="col p-0">
                                            <p class="text-muted mb-0 text-end">VV promedio</p>
                                        </div>
                                        <div class="col-auto">
                                            <select id="vv_meses_promedio_custom" class="form-select form-select-sm">
                                                <option value="1">1m</option>
                                                <option value="2">2m</option>
                                                <option value="3" selected="">3m</option>
                                                <option value="4">4m</option>
                                                <option value="5">5m</option>
                                                <option value="6">6m</option>
                                                <option value="7">7m</option>
                                                <option value="8">8m</option>
                                                <option value="9">9m</option>
                                                <option value="10">10m</option>
                                                <option value="11">11m</option>
                                                <option value="12">12m</option>
                                            </select>
                                        </div>
                                    </div>                                      
                                    <h5 class="mb-1"><span id="vv_promedio_3m">0</span></h5>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="p-3 border border-dashed border-start-0">
                                    <h5 id="vv_salida_5m" class="mb-1 text-uppercase">
                                        <div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>
                                    </h5>
                                    <p class="text-muted mb-0">VV promedio 5m</p>
                                    <h5 class="mb-1"><span id="vv_promedio_5m">0</span></h5>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="text-center text-muted text-uppercase fw-semibold text-truncate fs-12 mb-2">Total unidades</h6>
                                <h4 id="unidades_totales" class="fs- mb-0 text-center">
                                    <div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>
                                </h4>
                                <div id="cont_pie_chart"></div>
                                
                            </div>
                        </div>

                        <div class="table-responsive mt-3">
                            <table
                                class="table table-borderless table-sm table-centered align-middle table-nowrap mb-0">
                                <tbody class="border-0">
                                    <tr>
                                        <td>
                                            <h4 class="text-truncate fs-14 fs-medium mb-0"><i class="ri-stop-fill align-middle fs-18 txt_comprado me-2"></i>Escrituras</h4>
                                        </td>
                                        <td class="text-end">
                                            <p id="cant_escrituras" class="text-primary fw-medium fs-12 mb-0"></p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h4 class="text-truncate fs-14 fs-medium mb-0"><i class="ri-stop-fill align-middle fs-18 txt_promesado me-2"></i>Promesas</h4>
                                        </td>
                                        <td class="text-end">
                                            <p id="cant_promesas" class="text-primary fw-medium fs-12 mb-0"></p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h4 class="text-truncate fs-14 fs-medium mb-0"><i class="ri-stop-fill align-middle fs-18 txt_reservado me-2"></i>Reservas</h4>
                                        </td>
                                        <td class="text-end">
                                            <p id="cant_reservas" class="text-primary fw-medium fs-12 mb-0"></p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h4 class="text-truncate fs-14 fs-medium mb-0"><i class="ri-stop-fill align-middle fs-18 txt_disponible me-2"></i>Disponibles</h4>
                                        </td>
                                        <td class="text-end">
                                            <p id="cant_disponibles" class="text-primary fw-medium fs-12 mb-0"></p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="edificio" class="btn btn-primary d-block mx-auto btn-label waves-effect waves-light rounded-pill"><i class="ri-building-4-line label-icon align-middle rounded-pill fs-16 me-2"></i> VER DISTRIBUCIÓN EDIFICIO</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="fw-medium text-muted mb-0">Reservas del mes</p>
                                        <h2 class="mt-4 ff-secondary fw-semibold"><span id="unidades_reservas_mes" class="counter-value" data-target="0">0</span></h2>
                                        <p id="text_mes_previo_res" class="mb-0 text-muted">.</p>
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

                    <div class="col-md-3">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="fw-medium text-muted mb-0">Promesas del mes</p>
                                        <h2 class="mt-4 ff-secondary fw-semibold"><span id="unidades_promesas_mes" class="counter-value" data-target="0">0</span></h2>
                                        <p id="text_mes_previo" class="mb-0 text-muted">.</p>
                                    </div>
                                    <div>
                                        <div class="avatar-xs flex-shrink-0">
                                            <span class="avatar-title bg-info rounded-circle fs-2">
                                                <i data-feather="activity"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="fw-medium text-muted mb-0">Presupuesto del mes</p>
                                        <h2 class="mt-4 ff-secondary fw-semibold"><span id="presupuesto_mes" class="counter-value" data-target="0">0</span></h2>
                                        <p class="mb-0 text-muted"><span class="color-FFF">.</span></p>
                                    </div>
                                    <div>
                                        <div class="avatar-xs flex-shrink-0">
                                            <span class="avatar-title bg-primary rounded-circle fs-2">
                                                <i data-feather="check-circle"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="fw-medium text-muted mb-0">Cumplimiento del mes</p>
                                        <h2 class="mt-4 ff-secondary fw-semibold"><span id="cumplimiento_mes_porentaje" class="counter-value" data-target="0">0</span>%</h2>
                                        <p class="mb-0 text-muted"><span class="color-FFF">.</span></p>
                                    </div>
                                    <div>
                                        <div class="avatar-xs flex-shrink-0">
                                            <span class="avatar-title bg-primary rounded-circle fs-2">
                                                <i data-feather="percent"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card card-animate">
                            <div class="card-header">
                                <h4 class="card-title mb-0 flex-grow-1">Total venta mensual v/s presupuesto</h4>
                            </div>
                            <div class="card-header p-0 border-0 bg-light-subtle">
                                <div class="row g-0 text-center">
                                    <div class="col-sm-3">
                                        <div class="p-3 border border-dashed border-start-0">
                                            <h6 class="mb-1">Total bruto (UF)</h6>
                                            <p class="text-muted mb-0" id="total_bruto">-</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="p-3 border border-dashed border-start-0">
                                            <h6 class="mb-1">Total neto (UF)</h6>
                                            <p class="text-muted mb-0" id="total_neto">-</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="p-3 border border-dashed border-start-0">
                                            <h6 class="mb-1">Presupuesto del mes (UF)</h6>
                                            <p class="text-muted mb-0" id="presupuesto_mes_uf">-</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="p-3 border border-dashed border-start-0">
                                            <h6 class="mb-1">Cumplimiento del mes (%)</h6>
                                            <p class="text-muted mb-0" id="cumplimiento_mes_porcentaje" >-%</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="card bg-light overflow-hidden mb-0">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0"><b id="bar_cumplimiento_text" class="text-success">30%</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="progress bg-success-subtle rounded-0 animated-progress">
                                        <div id="bar_cumplimiento" class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card card-animate">
                            <div class="card-header">
                                <h4 class="card-title mb-0 flex-grow-1">Acumulado real v/s presupuesto</h4>
                            </div>
                            <div class="card-header p-0 border-0 bg-light-subtle">
                                <div class="row g-0 text-center">
                                    <div class="col-sm-4">
                                        <div class="p-3 border border-dashed border-start-0">
                                            <h6 class="mb-1">Acumulado real (UF)</h6>
                                            <p class="text-muted mb-0" id="acumulado_real">-</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="p-3 border border-dashed border-start-0">
                                            <h6 class="mb-1">Presupuesto acumulado (UF)</h6>
                                            <p class="text-muted mb-0" id="presupuesto_acumulado">-</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="p-3 border border-dashed border-start-0">
                                            <h6 class="mb-1">Cumplimiento presupuesto acumulado (%)</h6>
                                            <p class="text-muted mb-0" id="porcentaje_presupuest_acumulado">-</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0 flex-grow-1">Tipologías</h4>
                            </div>
                            <div class="card-body">
                                <table id="table_proyectos_promesas_activas" class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Tipo</th>
                                            <th><center>Stock</center></th>
                                            <th><center>Mix</center></th>
                                            <th><center>Venta</center></th>
                                            <th><center>Saldo</center></th>
                                            <th>Avance de ventas</th>
                                            <th width="30"></th>
                                            <th><center>% Venta T</center></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Total</th>
                                            <th><center>-</center></th>
                                            <th><center>-%</center></th>
                                            <th><center>-</center></th>
                                            <th><center>-</center></th>
                                            <th>
                                                <div class="progress progress-md mb0 mt0">
                                                    <div class="progress-bar progress-bar-success" style="width: 0%;" role="progressbar">0%</div>
                                                </div>
                                            </th>
                                            <th></th>
                                            <th><center>-%</center></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="row">
            <div class="col-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0 flex-grow-1">Últimos 12 meses</h4>
                    </div>
                    <div id="base_chart1" class="card-body">
                        <div class="spinner-border d-block mx-auto text-primary" role="status"><span class="sr-only">Loading...</span></div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0 flex-grow-1">Score inmobiliario</h4>
                    </div>
                    <div class="card-body">
                        <div id="chart-gauge"  class="e-charts"></div>
                        <div class="alert alert-primary alert-border-left alert-dismissible fade shadow show size11" role="alert">
                            <!-- <i class="ri-user-smile-line me-3 align-middle fs-16"></i> -->
                            <strong>Calcula en una nota el estado de avance del proyecto basado en tres dimensiones clave:</strong>
                            <ul class="mb-0">
                                <li>Avance vs velocidad de venta esperada</li>
                                <li>Desviación por tipologías</li>
                                <li>Cumplimiento UF acumulado v/s presupuesto acumulado</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0 flex-grow-1">Costos de Promociones</h4>
                    </div>
                    <div id="chart_promociones" class="card-body">
                        <div class="spinner-border d-block mx-auto text-primary" role="status"><span class="sr-only">Loading...</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- container-fluid -->
</div>


<?php include('footer.php');?>

<script>
$("#InformeDeVentas").addClass("show");
$("#menu_iv_proyecto").addClass("active");
$("#menu_InformeDeVentas").addClass("active");
$("#menu_InformeDeVentas").attr("aria-expanded", "true");   

var nota_1=0;
var nota_2=0;
var nota_3=0;
$(document).ready(function() {
    lista_empresa('id_empresa', 0);
    lista_periodo('periodo');
    $('#id_proyecto').change(function() {
        localStorage.setItem('id_proyecto', $('#id_proyecto').val());
        cargar_data_proyecto($('#id_proyecto').val());
        $('#titulo_caja').html($('#id_proyecto option:selected').text());
    });

    $('#id_empresa').change(function() {
        localStorage.setItem('id_empresa', $('#id_empresa').val());
        $('#id_empresa_activa').val($('#id_empresa option:selected').val());
        lista_proyecto('id_proyecto', '');
    });

    $('#periodo').change(function() {
        localStorage.setItem('periodo', $('#periodo').val());
        cargar_data_proyecto($('#id_proyecto').val());
        $('#titulo_caja').html($('#id_proyecto option:selected').text());
    });
    $('#vv_meses_promedio_custom').change(function() {
        cargar_data_proyecto($('#id_proyecto').val());
    });

    $(".month_picker").flatpickr({
        locale: {
            firstDayOfWeek: 1,
            weekdays: {
            shorthand: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
            longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],         
            }, 
            months: {
            shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Оct', 'Nov', 'Dic'],
            longhand: ['Enero', 'Febreo', 'Мarzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            },
        },
        plugins: [
            new monthSelectPlugin({
                shorthand: true, //defaults to false
                dateFormat: "Y-F", //defaults to "F Y"
                altFormat: "Y-F", //defaults to "F Y"
                theme: "dark" // defaults to "light"
            })
        ]
    });


    
});
function getChartColorsArray(chartId) {
    if (document.getElementById(chartId) !== null) {
        var colors = document.getElementById(chartId).getAttribute("data-colors");
        colors = JSON.parse(colors);
        return colors.map(function (value) {
            var newValue = value.replace(" ", "");
            if (newValue.indexOf(",") === -1) {
                var color = getComputedStyle(document.documentElement).getPropertyValue(newValue);
                if (color) return color;
                else return newValue;;
            } else {
                var val = value.split(',');
                if (val.length == 2) {
                    var rgbaColor = getComputedStyle(document.documentElement).getPropertyValue(val[0]);
                    rgbaColor = "rgba(" + rgbaColor + "," + val[1] + ")";
                    return rgbaColor;
                } else {
                    return newValue;
                }
            }
        });
    }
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

            $("#" + div).html('');
            if (resp.estado == 1) {
                //console.log(resp);
                var id_empresa_activa = '';
                for (var key in resp.registros) {
                    if(id_empresa==resp.registros[key].id){
                        
                        $("#" + div).append('<option value="' + resp.registros[key].id + '" selected>' + resp.registros[key].nombre + "</option>");
                        $('#id_empresa_activa').val(id_empresa);
                    }else{
                        if(localStorage.getItem('id_empresa')==resp.registros[key].id){
                            $('#id_empresa_activa').val(resp.registros[key].id);
                            $("#" + div).append('<option value="' + resp.registros[key].id + '" selected>' + resp.registros[key].nombre + "</option>");
                        }else{
                            $("#" + div).append('<option value="' + resp.registros[key].id + '">' + resp.registros[key].nombre + "</option>");
                        }
                    }
                }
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
                    } else {
                        if (resp.registros[key].id == id_proyecto) {
                            selected = 'selected';
                            id_proyecto_activo = resp.registros[key].id;
                        } else{
                            if(localStorage.getItem('id_proyecto')==resp.registros[key].id){
                                selected = 'selected';
                                id_proyecto_activo = localStorage.getItem('id_proyecto');
                            }else{
                                selected = '';
                            }
                        }
                    }
                    $("#" + div).append('<option value="' + resp.registros[key].id + '" data-idhunter="'+resp.registros[key].id_dhunter+'" '+selected+'>' + resp.registros[key].nombre + "</option>");
                }
            } else {
                $("#" + div).html('');
            }
            
            cargar_data_proyecto(id_proyecto_activo);
            
            $('#titulo_caja').html($('#id_proyecto option:selected').text());
            
        },
        function(resp) {
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'GET'
    );
}
function capturar_periodo(){
    var meses = ['Enero', 'Febreo', 'Мarzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    var fecha = $('#periodo').val();
    var sep = fecha.split('-');
    var indice = $.inArray(sep[1], meses);
    return sep[0]+'-'+(indice + 1);
}
function lista_periodo(div) {
    // meses = ['No Disponible', 'ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'];

    var meses = ['Enero', 'Febreo', 'Мarzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    var fecha = new Date();
    var ano = fecha.getFullYear();
    var mes = fecha.getMonth();

    // var ano_min = 2018;
    // var ano_max = ano;

    // $("#" + div).html('');
    // var selected = '';
    // for (var a = ano_max; a >= ano_min; a--) {
    //     for (var m = 12; m >= 1; m--) {
    //         if (ano == a && m == mes)
    //             selected = a + '-' + m + '-' + 01;
    //         $("#" + div).append(
    //             '<option value="' + a + '-' + m + '-' + 01 + '">' + a + ' ' + meses[m] + '</option>'
    //         );
    //     }
    // }
    // $('#' + div).val(selected);
    
    if((localStorage.getItem('periodo')!='null') && (localStorage.getItem('periodo')!=null)){
        $('#' + div).val(localStorage.getItem('periodo'));
    }else{
        $('#' + div).val(ano+'-'+meses[mes]);
    }
    // $("#" + div).select2();
}
function cargar_data_proyecto(id_proyecto) {
    cargar_costos_promociones();
    var api = new Api('promesas_activas', 'poryecto_estaditica');

    var vv_meses_promedio_custom = $('#vv_meses_promedio_custom').val();
    var fecha = capturar_periodo();
    var fecha_temp = new Date(fecha);
    var ano = fecha_temp.getFullYear();
    var mes = fecha_temp.getMonth() + 1;

    var datos = {};
    datos.id_proyecto = id_proyecto;
    datos.mes = mes;
    datos.ano = ano;
    datos.meses_promedio_custom = vv_meses_promedio_custom;

    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {

                /** left */
                var inicio_venta_temp = '-';
                if (resp.inicio_venta != '') {
                    inicio_venta_temp = resp.inicio_venta.split('-');
                    $('#inicio_venta').html(meses[parseInt(inicio_venta_temp[1])] + ' - ' + inicio_venta_temp[0]);
                }

                var fecha_termino_venta_temp = '-';
                if (resp.fecha_termino_venta != '') {
                    fecha_termino_venta_temp = resp.fecha_termino_venta.split('-');
                    $('#fecha_termino_venta').html(meses[parseInt(fecha_termino_venta_temp[1])] + ' - ' + fecha_termino_venta_temp[0]);
                }

                var fecha_inicio_escritura_temp = '-';
                if (resp.fecha_inicio_escritura != '') {
                    fecha_inicio_escritura_temp = resp.fecha_inicio_escritura.split('-');
                    if(parseInt(fecha_inicio_escritura_temp[1])==0){
                        $('#fecha_inicio_escritura').html(meses[parseInt(fecha_inicio_escritura_temp[1])]);
                    }else{
                        $('#fecha_inicio_escritura').html(meses[parseInt(fecha_inicio_escritura_temp[1])] + ' - ' + fecha_inicio_escritura_temp[0]);
                    }
                }

                $('#meses_venta_5_proyeccion').html(resp.meses_venta_5_proyeccion);

                $('#vv_promedio_3m').html(resp.vv_promedio_3m);
                var temp_3m = resp.vv_salida_3m.split('-');
                $('#vv_salida_3m').html('Salida<br>' + meses[parseInt(temp_3m[1])] + ' ' + temp_3m[0]);

                $('#vv_promedio_5m').html(resp.vv_promedio_5m);
                var temp_5m = resp.vv_salida_5m.split('-');
                $('#vv_salida_5m').html('Salida<br>' + meses[parseInt(temp_5m[1])] + ' ' + temp_5m[0]);

                $('#valor_stock').html(resp.unidades_disponibles);
                $('#unidades_totales').html(resp.unidades_totales);

                $('#base_chart_pie').html('<canvas id="myChart_pie"></canvas>');

                $('#cant_escrituras').html(parseInt(resp.unidades_escriturada));
                $('#cant_promesas').html(parseInt(resp.unidades_promesas));
                $('#cant_reservas').html(parseInt(resp.unidades_reservas));
                $('#cant_disponibles').html(parseInt(resp.unidades_otros + resp.unidades_disponibles));
                
                $('#cont_pie_chart').html('<div id="pie_chart" data-colors=\'["#F4516C", "#35A3F8", "#F6AE2D", "#34BFA2"]\' class="apex-charts" dir="ltr"></div>');
                var chartPieBasicColors = getChartColorsArray("pie_chart");
                if(chartPieBasicColors){
                    var options = {
                        series: [parseInt(resp.unidades_escriturada), parseInt(resp.unidades_promesas), parseInt(resp.unidades_reservas), parseInt(resp.unidades_otros + resp.unidades_disponibles)],
                        chart: {
                            height: 300,
                            type: 'pie',
                        },
                        labels: ['Escritura', 'Promesa', 'Reserva', 'Disponible'],
                        legend: {
                            show: false,
                            position: 'bottom'
                        },
                        dataLabels: {
                            dropShadow: {
                                enabled: false,
                            }
                        },
                        colors: chartPieBasicColors
                    };

                    var chart = new ApexCharts(document.querySelector("#pie_chart"), options);
                    chart.render();
                }

                /** top */
                /** box 1 */
                $('#unidades_promesas_mes').attr('data-target', resp.unidades_promesas_mes);
                var texto_mes_previo = '';
                if (resp.unidades_promesas_mes == resp.unidades_promesas_mes_previo)
                    texto_mes_previo = '<span class="badge bg-light text-warning mb-0"><i class="ri-subtract-fill align-middle"></i></span> vs. mes anterior';
                else if (resp.unidades_promesas_mes > resp.unidades_promesas_mes_previo)
                    texto_mes_previo = '<span class="badge bg-light text-success mb-0"><i class="ri-arrow-up-line align-middle"></i></span> vs. mes anterior';
                else if (resp.unidades_promesas_mes < resp.unidades_promesas_mes_previo)
                    texto_mes_previo = '<span class="badge bg-light text-danger mb-0"><i class="ri-arrow-down-line align-middle"></i></span> vs. mes anterior';

                $('#text_mes_previo').html(texto_mes_previo);

                $('#unidades_reservas_mes').attr('data-target', resp.unidades_reservas_mes);
                var texto_mes_previo = '';
                if (resp.unidades_reservas_mes == resp.unidades_reservas_mes_previo)
                    texto_mes_previo = '<span class="badge bg-light text-warning mb-0"><i class="ri-subtract-fill align-middle"></i></span> vs. mes anterior';
                else if (resp.unidades_reservas_mes > resp.unidades_reservas_mes_previo)
                    texto_mes_previo = '<span class="badge bg-light text-success mb-0"><i class="ri-arrow-up-line align-middle"></i></span> vs. mes anterior';
                else if (resp.unidades_reservas_mes < resp.unidades_reservas_mes_previo)
                    texto_mes_previo = '<span class="badge bg-light text-danger mb-0"><i class="ri-arrow-down-line align-middle"></i></span> vs. mes anterior';

                $('#text_mes_previo_res').html(texto_mes_previo);

                $('#presupuesto_mes').attr('data-target', resp.presupuesto_mes);


                $('#cumplimiento_mes_porentaje').attr('data-target', resp.cumplimiento_mes_porentaje);

                /** botton */

                var deses_total = 0;
                for(var z=0;z<resp.desestimientos.length;z++){
                    deses_total+=resp.desestimientos[z].valor;
                }
                
                // totales UF          
                $('#total_bruto').html(formatoUF(resp.total_bruto));
                $('#total_neto').html(formatoUF(resp.total_neto-deses_total));
                $('#presupuesto_mes_uf').html(formatoUF(resp.presupuesto_mes_uf));
                var cumplimiento_por = 0;
                if(resp.presupuesto_mes_uf==0){
                    cumplimiento_por = 0;
                }else{
                    cumplimiento_por = Math.round(resp.total_bruto * 100 / resp.presupuesto_mes_uf);
                }
                $('#cumplimiento_mes_porcentaje').html(cumplimiento_por + '%');

                $('#bar_cumplimiento').css('width', cumplimiento_por+'%');
                $('#bar_cumplimiento').attr('aria-valuenow', cumplimiento_por);

                $('#bar_cumplimiento_text').html('UF '+formatoUF(resp.total_bruto) +' ('+cumplimiento_por+'%)');
                // acumilado UF
                $('#acumulado_real').html(formatoUF(resp.acumulado_real));
                $('#presupuesto_acumulado').html(formatoUF(resp.presupuesto_acumulado));
                $('#porcentaje_presupuest_acumulado').html(resp.porcentaje_presupuest_acumulado + '%');

                //TERMOMETRO
                var avance_esperado = (resp.meses_desde_inicio / resp.meses_venta_proyectados) * 100;
                var avance_real = (resp.unidades_vendidas / resp.unidades_totales) * 100;
                nota_1 = (avance_real / avance_esperado) * 10;
                if(nota_1>10){
                    nota_1 = 10;
                }

                nota_3 = (resp.total_venta_fecha_uf / resp.presupuesto_acumulado_fecha) * 10;
                if(nota_3>10){
                    nota_3 = 10;
                }
                //FIN - TERMOMETRO

                grafico1(resp.promesas_periodo, resp.metas, resp.reservas_periodo);
                tabla_informe();

                counter();
            } else {
                console.log('------------------------------------');
                console.log(resp);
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
function tabla_informe() {
    var id_proyecto = $('#id_proyecto').val();
    var tipologias = [];
    var guias = [];
    var unidades_principales = [];
    var piso_max = 1;
    var piso_min = 1;

    var api = new Api('unidad','ver_registros');

    var datos = {};
    datos.id_proyecto = id_proyecto;

    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                resp.registros.forEach(element => {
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

                //console.log(unidades_principales);
                //console.log(tipologias);
                var periodo_cap = capturar_periodo();
                var f_i = periodo_cap.split('-');
                var fecha_i = new Date(f_i[0], parseInt(f_i[1]), 0);

                var html = '';
                var total_unidades_principales = unidades_principales.length;
                var ventas_total_inicio=0;
                var stock_total=0;
                var ventas_total=0;
                var venta_t_total=0;

                for(var i=0;i<tipologias.length;i++){
                    for(var j=0;j<unidades_principales.length;j++){
                        if(tipologias[i]==unidades_principales[j].tipologia){
                            if((unidades_principales[j].estado_unidad.id==3) || (unidades_principales[j].estado_unidad.id==4)){
                                if(unidades_principales[j].fecha_promesa){
                                    var f = unidades_principales[j].fecha_promesa.split('-');
                                }else{
                                    var f = ['0000','00','00'];
                                }
                                var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                                if(fecha_check<=fecha_i){
                                    ventas_total_inicio++;
                                }
                            }
                        }
                    }
                }
                //console.log(ventas_total_inicio);

                var nota_tipologia_acum = 0;

                for(var i=0;i<tipologias.length;i++){
                    var stock = 0;
                    var ventas = 0;
                    for(var j=0;j<unidades_principales.length;j++){
                        if(tipologias[i]==unidades_principales[j].tipologia){
                            stock++;

                            if((unidades_principales[j].estado_unidad.id==3) || (unidades_principales[j].estado_unidad.id==4)){
                                if(unidades_principales[j].fecha_promesa){
                                    var f = unidades_principales[j].fecha_promesa.split('-');
                                }else{
                                    var f = ['0000','00','00'];
                                }
                                var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                                if(fecha_check<=fecha_i){
                                    ventas++;
                                }
                            }
                        }
                    }

                    var mix = Math.round((stock*100)/total_unidades_principales);
                    var avance = Math.round((ventas*100)/stock);
                    var venta_t = Math.round((ventas*100)/ventas_total_inicio);
                    if(avance>50){
                        var color_bar = 'bg-success';
                    }else{
                        var color_bar = 'bg-danger';
                    }

                    html+='<tr>'+
                            '<td>'+tipologias[i]+'</td>'+
                            '<td><center>'+stock+'</center></td>'+
                            '<td><center>'+mix+'%</center></td>'+
                            '<td><center>'+ventas+'</center></td>'+
                            '<td><center>'+(stock - ventas)+'</center></td>'+
                            '<td valign="middle">'+
                                '<div class="progress progress-md animated-progress">'+
                                    '<div class="progress-bar '+color_bar+'" style="width: '+avance+'%;" role="progressbar"></div>'+
                                '</div>'+
                            '</td>'+
                            '<td><b>'+avance+'%</b></td>'+
                            '<td><center>'+venta_t+'%</center></td>'+
                          '</tr>';

                    stock_total=stock_total+stock;
                    ventas_total=ventas_total+ventas;
                    venta_t_total=venta_t_total+venta_t;
                }

                for(var i=0;i<tipologias.length;i++){
                    var stock = 0;
                    var ventas = 0;
                    for(var j=0;j<unidades_principales.length;j++){
                        if(tipologias[i]==unidades_principales[j].tipologia){
                            stock++;

                            if((unidades_principales[j].estado_unidad.id==3) || (unidades_principales[j].estado_unidad.id==4)){
                                if(unidades_principales[j].fecha_promesa){
                                    var f = unidades_principales[j].fecha_promesa.split('-');
                                }else{
                                    var f = ['0000','00','00'];
                                }
                                var fecha_check = new Date(f[0], (parseInt(f[1]) - 1), f[2]);
                                if(fecha_check<=fecha_i){
                                    ventas++;
                                }
                            }
                        }
                    }

                    var cal1 = 0;
                    var cal2 = 0;
                    if(stock_total==0){
                        cal1 = 0;
                    }else{
                        cal1 = (stock/stock_total)
                    }
                    if(ventas_total==0){
                        cal2 = 0;
                    }else{
                        cal2 = (ventas/ventas_total)
                    }

                    var desviacion_tipologia = Math.abs(cal1 - cal2);
                    var nota_tipología = 10 - ((desviacion_tipologia * 100) / 10);

                    nota_tipologia_acum+=nota_tipología;

                    // console.log(tipologias[i]);
                    // console.log(desviacion_tipologia);
                    // console.log(nota_tipología);

                    // console.log('---');
                }

                // desviación_tipología = abs(%stock - %ventas)
                // nota_tipología = 10 - (desviación × 100 / tolerancia_aceptable)
                // → usar tolerancia de 10%
                // → promediar notas por tipología (idealmente ponderado por volumen de stock)

                nota_2 = (nota_tipologia_acum/tipologias.length);

                graf_termometro();

                var avance_total = Math.round((ventas_total*100)/stock_total);
                if(avance_total>50){
                    var color_bar_total = 'bg-success';
                }else{
                    var color_bar_total = 'bg-danger';
                }
                var html2 = '<tr>'+
                                '<th>TOTAL</th>'+
                                '<th><center>'+stock_total+'</center></th>'+
                                '<th><center>100%</center></th>'+
                                '<th><center>'+ventas_total+'</center></th>'+
                                '<th><center>'+(stock_total - ventas_total)+'</center></th>'+
                                '<th>'+
                                    '<div class="progress progress-md animated-progress">'+
                                        '<div class="progress-bar '+color_bar_total+'" style="width: '+avance_total+'%;" role="progressbar"></div>'+
                                    '</div>'+
                                '</th>'+
                                '<th><b>'+avance_total+'%</b></th>'+
                                '<th><center>100%</center></th>'+
                            '</tr>';
                $('#table_proyectos_promesas_activas tbody').html(html);
                $('#table_proyectos_promesas_activas tfoot').html(html2);
            }
        },
        function(resp) {
            cargando.load(0);
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'GET'
    );
}
function grafico1(promesas_periodo, metas, reservas_periodo) {
    $('#base_chart1').html('<div class="spinner-border d-block mx-auto text-primary" role="status"><span class="sr-only">Loading...</span></div>');
    

    var etiqueta = [];
    var promesas = [0,0,0,0,0,0,0,0,0,0,0,0];
    var reservas = [0,0,0,0,0,0,0,0,0,0,0,0];
    var metas_ = [0,0,0,0,0,0,0,0,0,0,0,0];

    var fecha_fin = capturar_periodo();
    fecha_fin = fecha_fin.split('-');
    var ultimodia = new Date(fecha_fin[0], fecha_fin[1], 0);
    ultimodia = ultimodia.getDate();
    fecha_fin = fecha_fin[0]+'-'+format_month(fecha_fin[1])+'-'+ultimodia;

    var periodos = get_periodos(fecha_fin);
    etiqueta = periodos.etiquetas_nom;
    //console.log(periodos);

    for(var i=0;i<etiqueta.length;i++){
        var sep_eval = periodos.etiquetas_num[i].split('-');
        var ano_eval = sep_eval[0];
        var mes_eval = sep_eval[1];
        metas_[i]=get_meta(ano_eval, mes_eval, metas);
        promesas[i]=get_prom_res(parseInt(ano_eval), parseInt(mes_eval), promesas_periodo);
        reservas[i]=get_prom_res(parseInt(ano_eval), parseInt(mes_eval), reservas_periodo);

    }
    //console.log(metas_);
    //console.log(promesas);
    //console.log(reservas);

    if(!etiqueta[0]){
        var f = new Date(fecha_fin);
        f.setMonth(f.getMonth() - 12);
        var fecha_ini = f;
    }else{
        var fecha_ini = etiqueta[0].split('-');
        fecha_ini = fecha_ini[1]+'-'+format_month(meses_abr.indexOf(fecha_ini[0]))+'-01';
    }

    var id_proyecto_dhunter = $('#id_proyecto option:selected').attr('data-idhunter');
    if(id_proyecto_dhunter==0){
        var cotizaciones = [0,0,0,0,0,0,0,0,0,0,0,0];
        const labels = etiqueta;
            const data = {
                labels: labels,
                datasets: [{
                        label: 'Metas',
                        data: metas_,
                        backgroundColor: '#00E2FF00',
                        borderColor: '#00E2FF',
                        type: 'line',
                        yAxisID: "y-axis-1",
                        order: 0
                    },
                    {
                        label: 'Nº DE PROMESAS MES',
                        backgroundColor: '#35A3F8',
                        borderColor: '#35A3F8',
                        data: promesas,
                        yAxisID: "y-axis-1",
                        order: 1
                    },
                    {
                        label: 'Nº DE RESERVAS MES',
                        backgroundColor: '#f6ae2d',
                        borderColor: '#f6ae2d',
                        data: reservas,
                        yAxisID: "y-axis-1",
                        order: 1
                    }
                    ,
                    {
                        label: 'Nº COTIZACIONES',
                        backgroundColor: 'rgb(75, 56, 179)',
                        borderColor: 'rgb(75, 56, 179)',
                        data: cotizaciones,
                        yAxisID: "y-axis-2",
                        order: 1
                    }
                ]
            };
            const config = {
                type: 'bar',
                data: data,                    
                options: {
                    scales: {
                        yAxes: [{
                            type: "linear", // only linear but allow scale type registration. This allows extensions to exist solely for log scale for instance
                            display: true,
                            position: "left",
                            id: "y-axis-1",
                        }, {
                            type: "linear", // only linear but allow scale type registration. This allows extensions to exist solely for log scale for instance
                            display: true,
                            position: "right",
                            id: "y-axis-2",
                            beginAtZero: true,
                            gridLines: {
                                drawOnChartArea: false
                            },
                            scaleLabel:{
                                display:true,
                                labelString:'Leads',
                                fontFamily:'Arial',
                                fontSize:12,
                                fontColor:'#CCCCCC'
                            }
                        }],
                        
                    }
                },
            };
            $('#base_chart1').html('<canvas id="myChart1"></canvas>');
            const myChart = new Chart(
                document.getElementById('myChart1'),
                config
            );
    }else{
        $.ajax({
            type: 'POST',
            url: 'https://datahunter.cl/sistema/lib/modulos/cotizacion/modulo.php',
            data: {idfuncion:48, id_proyecto:id_proyecto_dhunter, fechai:fecha_ini, fechaf:fecha_fin},
            dataType: 'json',
            success: function(a){
                //console.log(a);
                var f = fecha_fin.split('-');
                var cot_anos = {};
                for(var i=0;i<a.info.length;i++){
                    var fecha_cap = new Date(a.info[i].fecha);

                    if(cot_anos[fecha_cap.getFullYear()]===undefined){
                        cot_anos[fecha_cap.getFullYear()]={};
                        for(var m=1;m<=12;m++){
                            if((fecha_cap.getFullYear()==f[0]) && (m>parseInt(f[1]))){

                            }else{
                                cot_anos[fecha_cap.getFullYear()][m]=0;
                            }
                        }                   
                    }
                    var mes = fecha_cap.getMonth()+1;
                    cot_anos[fecha_cap.getFullYear()][mes]++;
                }
                var cotizaciones = [];

                $.each(cot_anos, function(indexInArray, cotValue) {
                    $.each(cotValue, function(indexInArray2, valueOfElement2) {
                        cotizaciones.push(valueOfElement2);
                    });
                });

                cotizaciones=cotizaciones.slice(cotizaciones.length - 12);

                const labels = etiqueta;
                const data = {
                    labels: labels,
                    datasets: [{
                            label: 'Metas',
                            data: metas_,
                            backgroundColor: '#00E2FF00',
                            borderColor: '#00E2FF',
                            type: 'line',
                            yAxisID: "y-axis-1",
                            order: 0
                        },
                        {
                            label: 'Nº DE PROMESAS MES',
                            backgroundColor: '#35A3F8',
                            borderColor: '#35A3F8',
                            data: promesas,
                            yAxisID: "y-axis-1",
                            order: 1
                        },
                        {
                            label: 'Nº DE RESERVAS MES',
                            backgroundColor: '#f6ae2d',
                            borderColor: '#f6ae2d',
                            data: reservas,
                            yAxisID: "y-axis-1",
                            order: 2
                        }
                        ,
                        {
                            label: 'Nº COTIZACIONES',
                            backgroundColor: 'rgb(75, 56, 179)',
                            borderColor: 'rgb(75, 56, 179)',
                            data: cotizaciones,
                            yAxisID: "y-axis-2",
                            order: 3
                        }
                    ]
                };
                const config = {
                    type: 'bar',
                    data: data,
                    options: {
                        scales: {
                            /*
                            yAxes: [{
                                type: "linear", // only linear but allow scale type registration. This allows extensions to exist solely for log scale for instance
                                display: true,
                                position: "left",
                                id: "y-axis-1",
                            }, {
                                type: "linear", // only linear but allow scale type registration. This allows extensions to exist solely for log scale for instance
                                display: true,
                                position: "right",
                                id: "y-axis-2",
                                beginAtZero: true,
                                gridLines: {
                                    drawOnChartArea: false
                                },
                                scaleLabel:{
                                    display:true,
                                    labelString:'Leads',
                                    fontFamily:'Arial',
                                    fontSize:12,
                                    fontColor:'#CCCCCC'
                                }
                            }],
                            */
                        }
                    },
                };
                $('#base_chart1').html('<canvas id="myChart1"></canvas>');
                const myChart = new Chart(
                    document.getElementById('myChart1'),
                    config
                );
            },
            error: function(a){
                console.log(a);
            }
        });
    }
    
}
function graf_termometro(){

    var score = (nota_1*0.4) + (nota_2*0.3) + (nota_3*0.3);

    if(score<=3.333){
        var colores = [{
                        offset: 1,
                        color: "red"
                    }];
    }else{
        if((score>3.333)&&(score<=6.666)){
            var colores = [{
                        offset: 0.5,
                        color: "yellow"
                    }, {
                        offset: 1,
                        color: "red"
                    }];
        }else{
            var colores = [{
                        offset: 0,
                        color: "green"
                    }, {
                        offset: 0.3,
                        color: "yellow"
                    }, {
                        offset: 0.6,
                        color: "yellow"
                    }, {
                        offset: 1,
                        color: "red"
                    }];
        }
    }


    var chartDom = document.getElementById('chart-gauge');
    var myChart = echarts.init(chartDom);
    var option;

    option = {
        tooltip: {
            formatter: '{a} <br/>{b} : {c}%'
        },
        color: '#333333',
        textStyle: {
            fontFamily: 'Poppins, sans-serif',
        },
        progress: {
            show: true,
            itemStyle: {
                color: {
                    type: 'linear',
                    x: 1,
                    y: 0,
                    x2: 0,
                    y2: 0,
                    colorStops: colores,
                    global: false // default is false
                }
            }
        },
        series: [{
            name: '',
            type: 'gauge',
            min: 0,
            max: 10,
            progress: {
                show: true
            },
            detail: {
                valueAnimation: true,
                formatter: '{value}',
                color: '#858d98',
            },
            axisLabel: {
                color: '#858d98',
            },
            data: [{
                title: {
                    color: '#858d98',
                },
                value: score.toFixed(1),
                name: 'SCORE',
            }]
        }]
    };
option && myChart.setOption(option);

}

function cargar_costos_promociones() {
    var api = new Api('promocion', 'costos_por_mes');
    var fecha = capturar_periodo();
    var fecha_temp = fecha.split('-');
    var ano = fecha_temp[0];
    var mes = fecha_temp[1];

    var datos = {};
    datos.id_proyecto = $('#id_proyecto').val();
    datos.mes = mes;
    datos.ano = ano;
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                graficar_promociones(resp.costos_por_promocion);
            }
        },
        function(resp) {
            console.log(resp);
        },
        'GET'
    );

}

function graficar_promociones(costos) {
    var labels = [];
    var data = [];
    for(var i=0; i<costos.length; i++){
        labels.push(costos[i].nombre_promocion);
        data.push(costos[i].total_uf);
    }

    $('#chart_promociones').html('<canvas id="myChartPromociones"></canvas>');

    const ctx = document.getElementById('myChartPromociones').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Costos de Promociones (UF)',
                data: data,
                backgroundColor: '#34BFA2',
                borderColor: '#34BFA2',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

</script>

        