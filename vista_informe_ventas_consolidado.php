<?php include('header.php');?>
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Consolidado</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Informe de ventas</a></li>
                            <li class="breadcrumb-item active">Consolidado</li>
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
                            <div class="row g-6">
                                
                                <div class="col-xxl-4 col-sm-4">
                                    <div>
                                        <select id="id_empresa_c" class="selectpicker_empresa" multiple data-style="form-control"></select>
                                    </div>
                                </div>
                                
                                <div class="col-xxl-2 col-sm-4">
                                    <div>
                                        <select class="form-select" id="ano"></select>
                                    </div>
                                </div>

                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">PROMESAS TOTALES ACUMULADAS <i class="icon-info pointer" data-toggle="tooltip" title="Solo unidades principales."></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span id="promesas_totales_acumuladas" class="counter-value" data-target="0">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-info rounded-circle fs-2">
                                        <i data-feather="users"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">PRESUPUESTO PROMESAS AÑO</p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span id="presupuesto_promesas_ano" class="counter-value" data-target="0">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-primary rounded-circle fs-2">
                                        <i data-feather="activity"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">% CUMPLIMIENTO DEL AÑO <i class="icon-info pointer" data-toggle="tooltip" title="Cumplimiento de promesas sobre presupuesto anual"></i></p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span id="cumplimiento_ano" class="counter-value" data-target="0">0</span>%</h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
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
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0 flex-grow-1">Nº total promesas</h4>
                    </div>
                    <div id="base_chart2" class="card-body">
                        <div id="column_chart" data-colors='["--vz-info", "--vz-danger"]' class="apex-charts" dir="ltr"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0 flex-grow-1">Promesas por trimestre</h4>
                    </div>
                    <div id="base_chart3" class="card-body">
                        <div id="column_chart" data-colors='["--vz-info", "--vz-danger"]' class="apex-charts" dir="ltr"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0 flex-grow-1">Nº de <span class="fw-bold">Promesas acumuladas</span> <span class="num_ano"></span></h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2 pe-0">
                                <table class="table table-sm table_esp size8 mb-0">
                                    <thead>
                                        <th width="160" class="text-center">PROYECTOS</th>
                                    </thead>
                                    <tbody id="tbody1_tabla_promesas"></tbody>
                                </table>
                            </div>

                            <div class="col-md-10 ps-0">
                                <table class="table table-sm table_esp size8 mb-0">
                                    <thead id="thead_tabla_promesas">
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">ENE</th>
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">FEB</th>
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">MAR</th>
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">ABR</th>
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">MAY</th>
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">JUN</th>
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">JUL</th>
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">AGO</th>
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">SEP</th>
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">OCT</th>
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">NOV</th>
                                        <th width="7.6%" class="px7 text-uppercase fw-normal size8 text-center">DIC</th>
                                        <th class="px7 text-uppercase size8 text-center">TOTAL</th>
                                    </thead>
                                    <tbody id="tbody2_tabla_promesas"></tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2 pe-0">
                                <table class="table table-sm table_esp size8">
                                    <tbody id="tbody1_tabla_totales">
                                        <tr>
                                            <td class="text-uppercase" style="border-bottom:1px solid #F0F0F0">TOTAL BRUTO UF</td>
                                        </tr>
                                        <tr>
                                            <td class="text-uppercase" style="border-bottom:1px solid #F0F0F0">TOTAL NETO UF</td>
                                        </tr>
                                        <tr class="bg-success-subtle">
                                            <td class="text-uppercase" style="border-bottom:1px solid #F0F0F0">PRESUPUESTO</td>
                                        </tr>
                                        <tr>
                                            <td class="text-uppercase" style="border-bottom:1px solid #F0F0F0">CUMPLIMIENTO (%)</td>
                                        </tr>
                                        <tr>
                                            <td class="text-uppercase" style="border-bottom:1px solid #F0F0F0">ACUMULADO REAL UF</td>
                                        </tr>
                                        <tr class="bg-success-subtle">
                                            <td class="text-uppercase" style="border-bottom:1px solid #F0F0F0">PRESUPUESTO ACUMULADO UF</td>
                                        </tr>   
                                        <tr>
                                            <td class="text-uppercase" style="border-bottom:1px solid #F0F0F0">CUMPLIMIENTO (%)</td>
                                        </tr>                                           
                                    </tbody>
                                </table>
                            </div>

                            <div class="col-md-10 ps-0">
                                <table class="table table-sm table_esp size8">
                                    <tbody id="tbody4_tabla_promesas">                                        
                                        <!-- TOTALES -->
                                        <tr class="" style="border-bottom:1px solid #F0F0F0;">
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                        </tr>
                                        <tr class="" style="border-bottom:1px solid #F0F0F0;">
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                        </tr>
                                        <tr class="bg-success-subtle" style="border-bottom:1px solid #F0F0F0;">
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                        </tr>
                                        <tr class="" style="border-bottom:1px solid #F0F0F0;">
                                            <td>0%</td>
                                            <td>0%</td>
                                            <td>0%</td>
                                            <td>0%</td>
                                            <td>0%</td>
                                            <td>0%</td>
                                            <td>0%</td>
                                            <td>0%</td>
                                            <td>0%</td>
                                            <td>0%</td>
                                            <td>0%</td>
                                            <td>0%</td>
                                            <td>0%</td>
                                        </tr>
                                        <tr class="" style="border-bottom:1px solid #F0F0F0;">
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                        </tr>
                                        <tr class="" style="border-bottom:1px solid #F0F0F0;">
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                        </tr>                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0 flex-grow-1">Presupuesto</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table_esp size8">
                            <thead>
                                <th class="text-center">PRES. MES</th>
                                <th class="text-center">% CUMPL</th>
                            </thead>
                            <tbody id="tbody_tabla_presupuesto"></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0 flex-grow-1">Avance a la fecha</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table_esp size8">
                            <thead>
                                <th>UNIDADES</th>
                                <th>PROMESAS</th>
                                <th>STOCK</th>
                                <th>% PROM.</th>
                            </thead>
                            <tbody id="tbody_tabla_avance"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0 flex-grow-1">Información bróker</h4>
                    </div>
                    <div id="chart-broker" class="card-body"></div>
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


<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/js/bootstrap.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.15/dist/js/bootstrap-select.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.15/dist/css/bootstrap-select.min.css">

<script>
$("#InformeDeVentas").addClass("show");
$("#menu_iv_consolidado").addClass("active");
$("#menu_InformeDeVentas").addClass("active");
$("#menu_InformeDeVentas").attr("aria-expanded", "true"); 

$(document).ready(function() {
    lista_empresa_consolidado('id_empresa_c', 0);
    lista_ano('ano');

    $('#id_empresa_c').change(function() {
        localStorage.setItem('id_empresas_activas',$('#id_empresa_c').val().toString());
        cargar_data_consolidado();
    });
    $('#ano').change(function() {
        localStorage.setItem('ano', $('#ano').val());
        cargar_data_consolidado();
    });
});
function lista_ano(div) {
    var fecha = new Date();
    var ano = fecha.getFullYear();

    var ano_min = 2018;
    var ano_max = ano;
    var selected='';

    for (var a = ano_max; a >= ano_min; a--) {
        if(localStorage.getItem('ano')==a){
            selected = 'selected';
        }else{
            selected = '';
        }
        $("#"+div).append('<option value="'+a+'" '+selected+'>'+a+'</option>');
    }
}
function lista_empresa_consolidado(div) {
    var api = new Api('empresa', 'ver_registros');
    if(localStorage.getItem('id_empresas_activas')==null){
        var empresas_activas = ['1'];
    }else{
        var empresas_activas = localStorage.getItem('id_empresas_activas').split(',');
    }
    var datos = {};
    datos.estado = 1;

    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                //console.log(resp);
                var html = '';
                for (var key in resp.registros) {
                    if($.inArray(resp.registros[key].id+'', empresas_activas)==-1){
                        html+='<option value="' + resp.registros[key].id + '">' + resp.registros[key].nombre + "</option>";
                    }else{
                        html+='<option value="' + resp.registros[key].id + '" selected>' + resp.registros[key].nombre + "</option>";
                    }
                }
                $("#"+div).html(html);
                $('.selectpicker_empresa').selectpicker({
                    noneSelectedText:'Nada seleccionado'
                });

                cargar_data_consolidado();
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
function ir_ventas(id_proyecto, id_empresa){
    localStorage.setItem('id_empresa', id_empresa);
    localStorage.setItem('id_proyecto', id_proyecto);
    top.location.href="iv_proyecto";
}
function ir_edificio(id_proyecto, id_empresa){
    localStorage.setItem('id_empresa', id_empresa);
    localStorage.setItem('id_proyecto', id_proyecto);
    top.location.href="edificio";
}
function cargar_data_consolidado() {
    cargar_costos_promociones();
    var api = new Api('promesas_activas', 'consolidado');

    var ano = $('#ano').val();
    var id_empresa = $('#id_empresa_c').val();

    $('.num_ano').html(ano);

    var datos = {};
    datos.id_empresa = id_empresa;
    datos.ano = ano;

    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {

                $('#promesas_totales_acumuladas').attr('data-target', resp.total_depto_promesas);
                $('#presupuesto_promesas_ano').attr('data-target', resp.presupuesto_promesa_ano);

                if(resp.presupuesto_promesa_ano==0){
                    var cumplimiento_ano = 0;
                }else{
                    var cumplimiento_ano = resp.total_depto_promesas * 100 / resp.presupuesto_promesa_ano;
                }
                
                $('#cumplimiento_ano').attr('data-target', Math.round(cumplimiento_ano));

                grafico2(resp.metas_meses, resp.promesas_periodo);
                grafico3(resp.metas_meses, resp.promesas_periodo);
                grafico_broker();

                var html_table1 = '';
                var html_table2 = '';
                var html_table3 = '';
                var html_table4 = '';

                var total_promesas_precio_uf = 0;
                var total_escrituras_precio_uf = 0;
                var total_acumulado_real_precio_uf = 0;
                var bruto_array = [0,0,0,0,0,0,0,0,0,0,0,0];
                var acumulado_real_array = [0,0,0,0,0,0,0,0,0,0,0,0];
                var presupuesto_suma = 0;
                var presupuesto_acumulado_total = 0;
                var real_anterior=0;
                var total_promesas_mes = [0,0,0,0,0,0,0,0,0,0,0,0];
                var total_promesas_ano = 0;
                var total_promesas_mes_p = 0;
                var array_color = ['','#e4e1f4','#e1ebfd','#e3f7ed','#dff0fa','#fff5da','#fde8e4','#e9ebec'];
                var total_avance_a_la_fecha = [0,0,0];

                //PRESUPUESTO MES
                var presupuesto_mes=resp['metas_meses'];
                //PRESUPUESTO AÑO
                var presupuesto_mes_total=resp['presupuesto_promesa_ano'];

                var total_presupuesto_mes = [0,0,0,0,0,0,0,0,0,0,0,0];
                var total_presupuesto_ano = 0;

                for($i=0;$i<resp.presupuesto_proyectos.length;$i++){//recorre los proyectos
                    //var cumpl = Math.round(parseInt(resp.presupuesto_proyectos[$i]['promesados']) * 100 / (parseInt(resp.presupuesto_proyectos[$i]['presupuesto_mes'])*12));

                    

                    //real_anterior += parseInt(resp.presupuesto_proyectos[$i]['acum_precio_promesa_anteriores']) + parseInt(resp.presupuesto_proyectos[$i]['acum_precio_escritura_anteriores']);
                    real_anterior += parseInt(resp.presupuesto_proyectos[$i]['acum_precio_promesa_anteriores']);

                    var btn_opt = '<div class="dropdown position-absolute top-0 end-0">'+
                                        '<div class="btn btn-light p-0" id="dropdownMenudiv1" data-bs-toggle="dropdown" aria-expanded="false">'+
                                            '<i class="mdi mdi-chevron-down"></i>'+
                                        '</div>'+
                                        '<div class="dropdown-menu" aria-labelledby="dropdownMenuButton1">'+
                                            '<a class="dropdown-item cursor-pointer" onclick="ir_ventas('+resp.presupuesto_proyectos[$i].id_proyecto+','+resp.presupuesto_proyectos[$i].id_empresa+')">Ver ventas</a>'+
                                            '<a class="dropdown-item cursor-pointer" onclick="ir_edificio('+resp.presupuesto_proyectos[$i].id_proyecto+','+resp.presupuesto_proyectos[$i].id_empresa+')">Ver edificio</a>'+
                                        '</div>'+
                                    '</div>';              
                    //console.log(resp.presupuesto_proyectos[$i]);
                    html_table1+='<tr><td bgcolor="'+array_color[resp.presupuesto_proyectos[$i]['id_empresa']]+'" class="position-relative">'+btn_opt+' '+resp.presupuesto_proyectos[$i]['nombre_proyecto']+' </td></tr>';

                    html_table3+='<tr>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][0]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][1]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][2]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][3]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][4]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][5]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][6]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][7]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][8]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][9]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][10]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesas_periodo'][11]+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesados']+'</td>'+
                                 '</tr>';

                    html_table4+='<tr>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['unidades_total']+'</td>'+
                                    '<td>'+resp.presupuesto_proyectos[$i]['promesados_todas']+'</td>'+
                                    '<td>'+(resp.presupuesto_proyectos[$i]['unidades_total'] - resp.presupuesto_proyectos[$i]['promesados_todas'])+'</td>'+
                                    '<td>'+Math.round((resp.presupuesto_proyectos[$i]['promesados_todas']*100)/resp.presupuesto_proyectos[$i]['unidades_total'])+'%</td>'+
                                 '</tr>';
                    total_avance_a_la_fecha[0]+=resp.presupuesto_proyectos[$i]['unidades_total'];
                    total_avance_a_la_fecha[1]+=resp.presupuesto_proyectos[$i]['promesados_todas'];
                    total_avance_a_la_fecha[2]+=(resp.presupuesto_proyectos[$i]['unidades_total'] - resp.presupuesto_proyectos[$i]['promesados_todas']);
                                 
                    total_promesas_precio_uf+=resp.presupuesto_proyectos[$i]['total_promesas_precio_uf'];
                    total_escrituras_precio_uf+=resp.presupuesto_proyectos[$i]['total_escrituras_precio_uf'];

                    // PRESUPUESTO MES NO ANUAL - POR PROYECTO
                    //presupuesto_suma+=resp.presupuesto_proyectos[$i]['presupuesto_mes_uf'];
                    presupuesto_suma+=0;
                    presupuesto_acumulado_total+=resp.presupuesto_proyectos[$i]['presupuesto_acumulado_total'];
                    for($y=0;$y<12;$y++){
                        bruto_array[$y]+=resp.presupuesto_proyectos[$i]['precios_periodo'][$y];
                        acumulado_real_array[$y]+=resp.presupuesto_proyectos[$i]['precios_periodo'][$y];
                        total_acumulado_real_precio_uf+=resp.presupuesto_proyectos[$i]['precios_periodo'][$y]; 
                        total_promesas_mes[$y]+=resp.presupuesto_proyectos[$i]['promesas_periodo'][$y];

                        //PRESUPUESTO MES X UF(MINIMO UNIDAD / ACUMULADO)
                        total_presupuesto_mes[$y]+=resp.presupuesto_proyectos[$i]['presupuesto_por_mes_uf'][$y];
                    }
                    
                    total_presupuesto_ano+=resp.presupuesto_proyectos[$i]['presupuesto_por_mes_uf_total'];
                    total_promesas_ano+=resp.presupuesto_proyectos[$i]['promesados'];
                    total_promesas_mes_p = resp.presupuesto_proyectos[$i]['promesados'];

                    /* CAJA DE PROMEDIOS */ 
                    var fecha_cap = new Date();

                    let year_ = fecha_cap.getFullYear();
                    let year_sel_ = parseInt($('#ano').val());
                    let month_ = fecha_cap.getMonth();

                    let promedio_ = 1;

                    if(year_sel_<year_)
                    {
                        promedio_ = 12;
                    }else{
                        promedio_ = month_+1;
                        if(promedio_>1)
                        promedio_ = promedio_-1;
                    }
                    //var cumpl = Math.round((parseInt(resp.presupuesto_proyectos[$i]['promesados']) * 100) / (parseInt(resp.presupuesto_proyectos[$i]['presupuesto_mes'])/promedio_));
                    var cumpl = Math.round((parseInt(resp.presupuesto_proyectos[$i]['promesados']) * 100) / (parseInt(total_promesas_mes_p)/promedio_));
                    if((total_promesas_mes_p/promedio_)==0)
                    {                    
                        html_table2+='<tr><td>'+(total_promesas_mes_p/promedio_).toFixed(1)+'</td><td>'+(0)+'%</td></tr>';
                    }else{
                        html_table2+='<tr><td>'+(total_promesas_mes_p/promedio_).toFixed(1)+'</td><td>'+(cumpl/promedio_)+'%</td></tr>';
                    }

                }

                html_table4+='<tr>'+
                                '<td bgcolor="#F0F0FF">'+(new Intl.NumberFormat('de-DE').format(total_avance_a_la_fecha[0]))+'</td>'+
                                '<td bgcolor="#F0F0FF">'+(new Intl.NumberFormat('de-DE').format(total_avance_a_la_fecha[1]))+'</td>'+
                                '<td bgcolor="#F0F0FF">'+(new Intl.NumberFormat('de-DE').format(total_avance_a_la_fecha[2]))+'</td>'+
                                '<td bgcolor="#F0F0FF">'+Math.round((total_avance_a_la_fecha[1]*100)/total_avance_a_la_fecha[0])+'%</td>'+
                             '</tr>';

                if(resp.velocidad_vta_promedio_3>0){
                    $meses_agotar_stock=Math.round(total_avance_a_la_fecha[2] / resp.velocidad_vta_promedio_3);
                }else{
                    $meses_agotar_stock='';
                }

                html_table4+='<tr>'+
                                '<td colspan="4" class="size10"><b>'+$meses_agotar_stock+'</b> meses para agotar stock <i class="icon-info pointer size10" data-toggle="tooltip" title="Segun velocidad de venta de los últimos 3 meses."></i></td>'+
                             '</tr>';

                html_table1 += '<tr class=""><td style="border-bottom:1px solid #F0F0F0">TOTAL MES</td></tr>';
                html_table3+='<tr>'+
                                    '<td>'+total_promesas_mes[0]+'</td>'+
                                    '<td>'+total_promesas_mes[1]+'</td>'+
                                    '<td>'+total_promesas_mes[2]+'</td>'+
                                    '<td>'+total_promesas_mes[3]+'</td>'+
                                    '<td>'+total_promesas_mes[4]+'</td>'+
                                    '<td>'+total_promesas_mes[5]+'</td>'+
                                    '<td>'+total_promesas_mes[6]+'</td>'+
                                    '<td>'+total_promesas_mes[7]+'</td>'+
                                    '<td>'+total_promesas_mes[8]+'</td>'+
                                    '<td>'+total_promesas_mes[9]+'</td>'+
                                    '<td>'+total_promesas_mes[10]+'</td>'+
                                    '<td>'+total_promesas_mes[11]+'</td>'+
                                    '<td>'+total_promesas_ano+'</td>'+
                                 '</tr>';

                html_table1 += '<tr class=""><td style="border-bottom:1px solid #F0F0F0">TOTAL PRESUPUESTO UNIDAD</td></tr>';
                html_table3+='<tr>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[0]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[1]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[2]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[3]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[4]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[5]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[6]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[7]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[8]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[9]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[10]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes[11]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(presupuesto_mes_total))+'</td>'+
                                 '</tr>';

                //var acumreal1 = acumulado_real_array[0] + real_anterior;
                var acumreal1 = bruto_array[0];
                var acumreal2 = bruto_array[1] + acumreal1;
                var acumreal3 = bruto_array[2] + acumreal2;
                var acumreal4 = bruto_array[3] + acumreal3;
                var acumreal5 = bruto_array[4] + acumreal4;
                var acumreal6 = bruto_array[5] + acumreal5;
                var acumreal7 = bruto_array[6] + acumreal6;
                var acumreal8 = bruto_array[7] + acumreal7;
                var acumreal9 = bruto_array[8] + acumreal8;
                var acumreal10 = bruto_array[9] + acumreal9;
                var acumreal11 = bruto_array[10] + acumreal10;
                var acumreal12 = bruto_array[11] + acumreal11;

                var acumpre1 = total_presupuesto_mes[0] ;
                var acumpre2 = total_presupuesto_mes[1] + acumpre1 ;
                var acumpre3 = total_presupuesto_mes[2] + acumpre2 ;
                var acumpre4 = total_presupuesto_mes[3] + acumpre3 ;
                var acumpre5 = total_presupuesto_mes[4] + acumpre4 ;
                var acumpre6 = total_presupuesto_mes[5] + acumpre5 ;
                var acumpre7 = total_presupuesto_mes[6] + acumpre6 ;
                var acumpre8 = total_presupuesto_mes[7] + acumpre7 ;
                var acumpre9 = total_presupuesto_mes[8] + acumpre8 ;
                var acumpre10 = total_presupuesto_mes[9] + acumpre9;
                var acumpre11 = total_presupuesto_mes[10] + acumpre10 ;
                var acumpre12 = total_presupuesto_mes[11] + acumpre11 ;

                var date_actual = new Date();
                var mes_actual = date_actual.getMonth() + 1;
                var ano_actual = date_actual.getFullYear();

                if(ano_actual==ano){
                    var cant_meses_presupuesto = mes_actual;
                }else{
                    var cant_meses_presupuesto = 12;
                }

                var desestimiento_f = [0,0,0,0,0,0,0,0,0,0,0,0];
                var deses_total = 0;
                for(var z=0;z<resp.desestimientos.length;z++){
                    var f_sep = resp.desestimientos[z].fecha_ingreso.split('-');
                    var month = parseInt(f_sep[1]) - 1;
                    desestimiento_f[month]+=resp.desestimientos[z].valor;
                    deses_total+=resp.desestimientos[z].valor;
                }

                for(var i=0;i<total_presupuesto_mes.length;i++){
                    if(total_presupuesto_mes[i]==0){
                        total_presupuesto_mes[i]=1;
                    }
                }

                // var total_promesas_escrituras = total_escrituras_precio_uf + total_promesas_precio_uf;
                var total_promesas_escrituras = total_promesas_precio_uf;

                var html_table5='<tr>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[0]))+'</td>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[1]))+'</td>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[2]))+'</td>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[3]))+'</td>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[4]))+'</td>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[5]))+'</td>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[6]))+'</td>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[7]))+'</td>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[8]))+'</td>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[9]))+'</td>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[10]))+'</td>'+
                                    '<td width="7.6%">'+(new Intl.NumberFormat('de-DE').format(bruto_array[11]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_promesas_escrituras))+'</td>'+
                                 '</tr>'+
                                 '<tr>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[0] - desestimiento_f[0]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[1] - desestimiento_f[1]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[2] - desestimiento_f[2]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[3] - desestimiento_f[3]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[4] - desestimiento_f[4]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[5] - desestimiento_f[5]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[6] - desestimiento_f[6]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[7] - desestimiento_f[7]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[8] - desestimiento_f[8]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[9] - desestimiento_f[9]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[10] - desestimiento_f[10]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(bruto_array[11] - desestimiento_f[11]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_promesas_escrituras - deses_total))+'</td>'+
                                 '</tr>'+
                                 '<tr class="bg-success-subtle" style="border-bottom:1px solid #F0F0F0;">'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[0]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[1]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[2]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[3]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[4]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[5]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[6]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[7]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[8]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[9]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[10]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[11]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_ano))+'</td>'+
                                '</tr>'+
                                '<tr>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[0]*100)/total_presupuesto_mes[0])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[1]*100)/total_presupuesto_mes[1])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[2]*100)/total_presupuesto_mes[2])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[3]*100)/total_presupuesto_mes[3])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[4]*100)/total_presupuesto_mes[4])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[5]*100)/total_presupuesto_mes[5])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[6]*100)/total_presupuesto_mes[6])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[7]*100)/total_presupuesto_mes[7])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[8]*100)/total_presupuesto_mes[8])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[9]*100)/total_presupuesto_mes[9])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[10]*100)/total_presupuesto_mes[10])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((bruto_array[11]*100)/total_presupuesto_mes[11])))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((total_promesas_escrituras*100)/(total_presupuesto_ano))))+'%</td>'+
                                 '</tr>'+
                                 '<tr>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal1))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal2))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal3))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal4))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal5))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal6))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal7))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal8))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal9))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal10))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal11))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal12))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumreal12))+'</td>'+
                                 '</tr>'+
                                 '<tr class="bg-success-subtle" style="border-bottom:1px solid #F0F0F0;">'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre1))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre2))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre3))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre4))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre5))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre6))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre7))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre8))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre9))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre10))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre11))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre12))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(acumpre12))+'</td>'+
                                '</tr>'+
                                '<tr style="border-bottom:1px solid #F0F0F0;">'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal1*100)/(acumpre1))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal2*100)/(acumpre2))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal3*100)/(acumpre3))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal4*100)/(acumpre4))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal5*100)/(acumpre5))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal6*100)/(acumpre6))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal7*100)/(acumpre7))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal8*100)/(acumpre8))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal9*100)/(acumpre9))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal10*100)/(acumpre10))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal11*100)/(acumpre11))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal12*100)/(acumpre12))))+'%</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(Math.round((acumreal12*100)/(acumpre12))))+'%</td>'+
                                 '</tr>';

                                 /*
                                 '<tr style="border-bottom:1px solid #F0F0F0;">'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[0]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[1]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[2]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[3]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[4]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[5]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[6]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[7]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[8]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[9]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[10]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_mes[11]))+'</td>'+
                                    '<td>'+(new Intl.NumberFormat('de-DE').format(total_presupuesto_ano))+'</td>'+
                                '</tr>'+
                                 */

                $('#tbody1_tabla_promesas').html(html_table1);
                $('#tbody_tabla_presupuesto').html(html_table2);
                $('#tbody2_tabla_promesas').html(html_table3);
                $('#tbody_tabla_avance').html(html_table4);
                $('#tbody4_tabla_promesas').html(html_table5);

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
function grafico2(metas, promesas) {
    $('#base_chart2').html('<canvas id="myChart2"></canvas>');
    var ano = $('#ano').val();
    var data = {
        labels: ['ENE-'+ano, 'FEB-'+ano, 'MAR-'+ano, 'ABR-'+ano, 'MAY-'+ano, 'JUN-'+ano, 'JUL-'+ano, 'AGO-'+ano, 'SEP-'+ano, 'OCT-'+ano, 'NOV-'+ano, 'DIC-'+ano],
        datasets: [{
                label: 'PRESUPUESTO',
                data: metas,
                backgroundColor: '#4b38b3',
            },
            {
                label: 'PROMESAS',
                data: promesas,
                backgroundColor: '#35A3F8',
            },
        ]
    };
    const config = {
        type: 'bar',
        data: data,
        options: {
            barValueSpacing: 20,
            scales: {
                /*
                yAxes: [{
                    ticks: {
                        min: 0,
                    }
                }]
                */
            },
        }
    };
    const myChart = new Chart(
        document.getElementById('myChart2'),
        config
    );
}
function grafico3(metas, promesas) {
    $('#base_chart3').html('<canvas id="myChart3"></canvas>');
    var metas_t = [(metas[0] + metas[1] + metas[2]),(metas[3] + metas[4] + metas[5]),(metas[6] + metas[7] + metas[8]),(metas[9] + metas[10] + metas[11])];
    var promesas_t = [(promesas[0] + promesas[1] + promesas[2]),(promesas[3] + promesas[4] + promesas[5]),(promesas[6] + promesas[7] + promesas[8]),(promesas[9] + promesas[10] + promesas[11])];
    var data = {
        labels: [
            "T1",
            "T2",
            "T3",
            "T4",
        ],
        datasets: [{
                label: 'PRESUPUESTO',
                data: metas_t,
                backgroundColor: '#4b38b3',
            },
            {
                label: 'PROMESAS',
                data: promesas_t,
                backgroundColor: '#35A3F8',
            },
        ]
    };
    const config = {
        type: 'bar',
        data: data,
        options: {
            barValueSpacing: 20,
            scales: {
                /*
                yAxes: [{
                    ticks: {
                        min: 0,
                    }
                }]
                */
            },
        }
    };
    const myChart = new Chart(
        document.getElementById('myChart3'),
        config
    );
}
function grafico_broker(){
    var ano = $('#ano').val();
    var api = new Api('broker', 'ver_broker_asignacion');
    var datos = {};

    api.request(datos,
        function(resp) {
            //console.log(resp);
            if (resp.estado == 1) {
                var broker = [];
                var escrituras = [];
                var promesas = [];
                var reservas = [];
                var total_asig = [];
                for(var i=0;i<resp.registros.length;i++){
                    broker[i] = resp.registros[i].nombre+' '+resp.registros[i].apellido_paterno;
                    escrituras[i] = [];
                    promesas[i] = [];
                    reservas[i] = [];
                    total_asig[i] = [];
                    for(var j=0;j<resp.registros[i].detalle_reservas_atendidas.length;j++){

                        if(resp.registros[i].detalle_reservas_atendidas[j].tipo_unidad=='Departamento'){

                            total_asig[i].push(resp.registros[i].detalle_reservas_atendidas[j].unidad);
                            switch(resp.registros[i].detalle_reservas_atendidas[j].unidad.estado_unidad){
                                case 2://Pre-Reservado
                                    var fe = resp.registros[i].detalle_reservas_atendidas[j].unidad.fecha_reserva.split('-');
                                    if(ano==fe[0]){
                                        reservas[i].push(resp.registros[i].detalle_reservas_atendidas[j].unidad);
                                    }
                                break;
                                case 3://Promesado
                                    var fe = resp.registros[i].detalle_reservas_atendidas[j].unidad.fecha_promesa.split('-');
                                    if(ano==fe[0]){
                                        promesas[i].push(resp.registros[i].detalle_reservas_atendidas[j].unidad);
                                    }
                                break;
                                case 4://Escriturada
                                    var fe = resp.registros[i].detalle_reservas_atendidas[j].unidad.fecha_escritura.split('-');
                                    if(ano==fe[0]){
                                        escrituras[i].push(resp.registros[i].detalle_reservas_atendidas[j].unidad);
                                    }
                                break;
                                case 5://Reserva Firmada
                                    var fe = resp.registros[i].detalle_reservas_atendidas[j].unidad.fecha_reserva.split('-');
                                    if(ano==fe[0]){
                                        reservas[i].push(resp.registros[i].detalle_reservas_atendidas[j].unidad);
                                    }
                                break;
                                case 6://Reserva Aprobada
                                    var fe = resp.registros[i].detalle_reservas_atendidas[j].unidad.fecha_reserva.split('-');
                                    if(ano==fe[0]){
                                        reservas[i].push(resp.registros[i].detalle_reservas_atendidas[j].unidad);
                                    }
                                break;
                                case 8://Pre-Reservado Broker
                                    var fe = resp.registros[i].detalle_reservas_atendidas[j].unidad.fecha_reserva.split('-');
                                    if(ano==fe[0]){
                                        reservas[i].push(resp.registros[i].detalle_reservas_atendidas[j].unidad);
                                    }
                                break;
                            }
                        }
                    }
                }
                // console.log(broker);
                // console.log(escrituras);
                // console.log(promesas);
                // console.log(reservas);
                // console.log(total_asig);

                var escrituras_num = [];
                var promesas_num = [];
                var reservas_num = [];
                var total_asig_num = [];

                for(var i=0;i<broker.length;i++){
                    escrituras_num[i] = escrituras[i].length;
                    promesas_num[i] = promesas[i].length;
                    reservas_num[i] = reservas[i].length;
                    total_asig_num[i] = total_asig[i].length;
                }

                $('#chart-broker').append('<span class="loader-chart"></span>');
                $('#chart-broker').html('<canvas id="ChartBroker"></canvas>');

                var etiqueta = broker;
                var promesas = promesas_num;
                var reservas = reservas_num;
            
                const labels = etiqueta;
                const data = {
                    labels: labels,
                    datasets: [
                        {
                            label: 'PROMESAS',
                            backgroundColor: '#35A3F8',
                            borderColor: '#35A3F8',
                            data: promesas,
                            yAxisID: "y-axis-1",
                            order: 1
                        },
                        {
                            label: 'RESERVAS',
                            backgroundColor: '#f6ae2d',
                            borderColor: '#f6ae2d',
                            data: reservas,
                            yAxisID: "y-axis-1",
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
                const myChart = new Chart(
                    document.getElementById('ChartBroker'),
                    config
                );
                $('.loader-chart').remove();

            } else {
                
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

function cargar_costos_promociones() {
    var api = new Api('promocion', 'costos_por_mes_ano');
    var ano = $('#ano').val();
    var id_empresa = $('#id_empresa_c').val();

    var datos = {};
    datos.id_empresa = id_empresa;
    datos.ano = ano;
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                graficar_promociones(resp.costos_por_mes);
            }
        },
        function(resp) {
            console.log(resp);
        },
        'GET'
    );

}

function graficar_promociones(costos) {
    var ano = $('#ano').val();
    var labels = [];
    var data = [];
    for(var i=1; i<=12; i++){
        data.push(costos[i]);
    }

    $('#chart_promociones').html('<canvas id="myChartPromociones"></canvas>');

    const ctx = document.getElementById('myChartPromociones').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['ENE-'+ano, 'FEB-'+ano, 'MAR-'+ano, 'ABR-'+ano, 'MAY-'+ano, 'JUN-'+ano, 'JUL-'+ano, 'AGO-'+ano, 'SEP-'+ano, 'OCT-'+ano, 'NOV-'+ano, 'DIC-'+ano],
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