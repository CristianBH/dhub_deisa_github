<?php include('header.php');?>
<script src='https://api.mapbox.com/mapbox-gl-js/v2.6.0/mapbox-gl.js'></script>
<link href='https://api.mapbox.com/mapbox-gl-js/v2.6.0/mapbox-gl.css' rel='stylesheet' />

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Comparador</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboards</a></li>
                            <li class="breadcrumb-item active">Comparador</li>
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
                                <div id="cont_multi_sel" class="col"></div>
                                <div class="col-auto">
                                    <button onclick="lista_proyecto()" type="button" class="btn btn-primary btn-label rounded-pill waves-effect waves-light"><i class="ri-filter-2-line label-icon align-middle rounded-pill fs-16 me-2"></i> Filtrar</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 col-xl">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="w-100">
                                <p class="fw-medium text-muted mb-0">Total unidades <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solamente unidades principales"></i></p>
                                <table id="valor_total_unidades" class="table table-sm size11 mt-4"></table>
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

            <div class="col-lg-4 col-xl">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="w-100">
                                <p class="fw-medium text-muted mb-0">Min. inmobiliario <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Incluye todas las unidades (IVA incluido)"></i></p>
                                <table id="valor_total_min_inmobiliario" class="table table-sm size11 mt-4"></table>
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

            <div class="col-lg-4 col-xl">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="w-100">
                                <p class="fw-medium text-muted mb-0">Promesas <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solamente unidades principales."></i></p>
                                <table id="valor_promesas" class="table table-sm size11 mt-4"></table>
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

            <div class="col-lg-4 col-xl">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="w-100">
                                <p class="fw-medium text-muted mb-0">Reservas <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solamente unidades principales. Estados: Reserva, Reserva aprobada y Reserva Firmada."></i></p>
                                <table id="valor_reservas" class="table table-sm size11 mt-4"></table>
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

            <div class="col-lg-4 col-xl">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="w-100">
                                <p class="fw-medium text-muted mb-0">Disponibles <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solamente unidades principales."></i></p>
                                <table id="valor_disponibles" class="table table-sm size11 mt-4"></table>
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
        </div>
        <div class="row">
            <div class="col-lg-4 col-xl-3 col-xxl-2">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="w-100">
                                <p class="fw-medium text-muted mb-0">Rendimiento del proyecto <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Total venta esperada sobre minimo inmobiliario"></i></p>
                                <table id="porcentaje_cumplimiento" class="table table-sm size11 mt-4"></table>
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
                            <div class="w-100">
                                <p class="fw-medium text-muted mb-0">Total venta esperada <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Incluye todas las unidades"></i></p>
                                <table id="venta_total_esperado" class="table table-sm size11 mt-4"></table>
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
                            <div class="w-100">
                                <p class="fw-medium text-muted mb-0">Venta a la fecha <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solo unidades en reserva, promesas o escritura"></i></p>
                                <table id="valor_total_unidad_fecha" class="table table-sm size11 mt-4"></table>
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
                            <div class="w-100">
                                <p class="fw-medium text-muted mb-0">Stock x vender <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solo unidades disponibles, bloqueadas y pre-reservadas (Precio inmobiliaria) (incluye unidades secundarias (estacionamiento y bodega))"></i></p>
                                <table id="valor_total_salaventa" class="table table-sm size11 mt-4"></table>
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
                            <div class="w-100">
                                <p class="fw-medium text-muted mb-0">UF/m<sup>2</sup> promedio x vender <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solo unidades disponibles"></i></p>
                                <table id="prom_x_vender_m2" class="table table-sm size11 mt-4"></table>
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
                            <div class="w-100">
                                <p class="fw-medium text-muted mb-0">UF/m<sup>2</sup> promedio vendido <i class="ri-information-line cursor-pointer" data-toggle="tooltip" title="Solo unidades en promesa o escritura"></i></p>
                                <table id="prom_vendido_m2" class="table table-sm size11 mt-4"></table>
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
            <div class="col-12">
                <div class="card card-animate">
                    <div class="card-body">
                        <div id="map" style="min-height:500px;"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- container-fluid -->
</div>
<?php include('footer.php');?>

<script>
$("#Dashboards").addClass("show");
$("#menu_comparador").addClass("active");
$("#menu_Dashboards").addClass("active");
$("#menu_Dashboards").attr("aria-expanded", "true");   

var map;

$(document).ready(function() {
    lista_proyecto();
});
function set_marker(geojson) {
    $(".marker").remove();
    for (const marker of geojson) {
        // Create a DOM element for each marker.
        const el = document.createElement('div');
        el.id = 'marker_' + marker.properties.id;
        el.className = 'marker';
        if(marker.properties.selected==1){
            el.style.backgroundImage = 'url(images/marker_map2.svg)';
        }else{
            el.style.backgroundImage = 'url(images/marker_map.svg)';
        }

        el.style.width = '26px';
        el.style.height = '36px';
        el.style.backgroundSize = '100%';

        el.addEventListener('click', () => {
            //window.alert(marker.properties.message);
        });

        // Add markers to the map.
        new mapboxgl.Marker(el)
            .setLngLat(marker.properties.coordinates)
            .setPopup(new mapboxgl.Popup().setHTML('<div class="box_map">' +
                '<h3>' + marker.properties.name + '</h3><hr>' +
                '<span>' + marker.properties.direccion + '</span>' +
                '</div>'))
            .addTo(map);

        map.flyTo({
            center: marker.properties.coordinates
        });
    }
}
function lista_proyecto() {
    var api = new Api('proyecto', 'verRegistrosPorEmpresa');
    const geojson = [];
    var datos = {};
    datos.estado = 1;
    api.request(datos,
        function(resp) {
            var proyectos_selected='';
            if(localStorage.getItem('id_proyecto')!=null && localStorage.getItem('id_proyecto')!='null'){
                proyectos_selected = localStorage.getItem('id_proyecto').split(',');
            }else{
                proyectos_selected=[];
            }
            
            var html ='<option>Selección de proyectos</option>';
            for(var i=0;i<resp.length;i++){
                html+='<optgroup label="'+resp[i].empresa+'">';
                for(var j=0;j<resp[i].proyectos.length;j++){
                    if($.inArray(''+resp[i].proyectos[j].id, proyectos_selected)>-1){
                        html+='<option value="'+resp[i].proyectos[j].id+'" selected>'+resp[i].proyectos[j].nombre+'</option>';
                        var selected = 1;
                    }else{
                        html+='<option value="'+resp[i].proyectos[j].id+'">'+resp[i].proyectos[j].nombre+'</option>';
                        var selected = 0;
                    }

                    var proy_map = {
                        'properties': {
                            'id': resp[i].proyectos[j].id,
                            'name': resp[i].proyectos[j].nombre,
                            'direccion': resp[i].proyectos[j].direccion,
                            'coordinates': [resp[i].proyectos[j].longitud, resp[i].proyectos[j].latitud],
                            'selected': selected
                        }
                    };
                    //console.log(proy_map);
                    geojson.push(proy_map);
                }
                html+='</optgroup>';
            }

            var html = '<select id="id_proyecto" name="id_proyecto" class="form-control" data-choices-multiple-groups="true" data-choices data-choices-removeItem multiple>'+html+'</select>';

            $("#cont_multi_sel").html(html);
            init_choice_select();
            $('#id_proyecto').change(function() {
                localStorage.setItem('id_proyecto', $('#id_proyecto').val());
            });
            //$("#" + div).select2();
            get_all_unidades();
            
            mapboxgl.accessToken = 'pk.eyJ1IjoibWFwYm94ZGFzaCIsImEiOiJjbDhuYnZmM3YxNGdyM29waW9ra2pkZjFkIn0.B9O5Yjg4H62xK_bUYYpr5Q';
            map = new mapboxgl.Map({
                container: 'map', // container ID
                style: 'mapbox://styles/mapbox/streets-v11', // style URL
                center: [-70.6504502, -33.437776], // starting position [lng, lat]
                zoom: 10 // starting zoom
            });
            set_marker(geojson);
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

    var total_unidades = 0;
    var promesas = 0;
    var disponibles = 0;
    var reservas = 0;
    var otros = 0;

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
            //console.log(resp);
            if (resp.estado == 1) {

                var nombre_proyecto='';
                resp.registros.forEach(element => {
                    nombre_proyecto = element.proyecto.nombre;
                    if(element.precio_minimo_inmobiliaria!=undefined)
                    uf_unidad_min_inmobiliario+= parseFloat(element.precio_minimo_inmobiliaria);

                    var html = '';
                    var tipo = element.tipo;
                    //var fecha = '';
                    var numero = element.numero;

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
                        //fecha = '';
                        if(tipo=='Departamento' || tipo=='Local'){
                            disponibles++;
                            uf_unidad_disponible[numero]+=parseFloat(element.uf_mt2);
                            uf_unidad_disponible_u[numero]+=1;
                        }
 
                        uf_unidad_totales_disponible+=parseFloat(element.precio_uf); // X VENDER
                    }
                    else if(element.estado_unidad.id == 2) // RESERVA
                    {
                        //var f = element.fecha_reserva.split('-');
                        //fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                        uf_unidad_totales+=parseFloat(element.precio_uf); // VENDIDO
                        if(tipo=='Departamento' || tipo=='Local'){
                            reservas++;
                        }
                        //uf_unidad_otro[numero]+=parseFloat(element.uf_mt2);
                        //uf_unidad_otro_u[numero]+=1;
                    }
                    else if(element.estado_unidad.id == 3) // PROMESADA
                    {
                        //var f = element.fecha_promesa.split('-');
                        //fecha = 'Promesa:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                        if(tipo=='Departamento' || tipo=='Local'){
                            promesas++;

                            uf_unidad_otro[numero]+=parseFloat(element.uf_mt2);
                            uf_unidad_otro_u[numero]+=1;
                        }
                        
                        uf_unidad_totales+=parseFloat(element.precio_uf); // VENDIDO
                    }
                    else if(element.estado_unidad.id == 4) // ESCRITURADA
                    {
                        //var f = element.fecha_escritura.split('-');
                        //fecha = 'Escritura:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                        if(tipo=='Departamento' || tipo=='Local'){
                            promesas++;
                            uf_unidad_otro[numero]+=parseFloat(element.uf_mt2);
                            uf_unidad_otro_u[numero]+=1;
                        }
                        
                        uf_unidad_totales+=parseFloat(element.precio_uf); // VENDIDO
                    }
                    else if(element.estado_unidad.id == 5) // RESERVA FIRMADA
                    {
                        //var f = element.fecha_reserva.split('-');
                        //fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                        uf_unidad_totales+=parseFloat(element.precio_uf); // VENDIDO
                        if(tipo=='Departamento' || tipo=='Local'){
                            reservas++;
                        
                            uf_unidad_otro[numero]+=parseFloat(element.uf_mt2);
                            uf_unidad_otro_u[numero]+=1;
                        }
                    }
                    else if(element.estado_unidad.id == 6) //RESERVA APROBADA
                    {
                        //var f = element.fecha_reserva.split('-');
                        //fecha = 'Reserva:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                        uf_unidad_totales+=parseFloat(element.precio_uf); // VENDIDO
                        if(tipo=='Departamento' || tipo=='Local'){
                            reservas++;
                        
                            uf_unidad_otro[numero]+=parseFloat(element.uf_mt2);
                            uf_unidad_otro_u[numero]+=1;
                        }
                    }
                    else if(element.estado_unidad.id == 7) // BLOQUEDO BROKER
                    {
                        //var f = element.fecha_reserva.split('-');
                        //fecha = 'Bloq broker:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                        uf_unidad_totales_disponible+=parseFloat(element.precio_uf); // X VENDER
                        if(tipo=='Departamento' || tipo=='Local'){
                            otros++;
                        }
                    }
                    else if(element.estado_unidad.id == 8) // PRE RESERVA
                    {
                        //var f = element.fecha_reserva.split('-');
                        //fecha = 'Pre-Reservado:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                        uf_unidad_totales_disponible+=parseFloat(element.precio_uf); // X VENDER
                        if(tipo=='Departamento' || tipo=='Local'){
                            otros++;
                        }
                    }
                    else if(element.estado_unidad.id == 9) // BLOQUEADO
                    {
                        //var f = element.fecha_reserva.split('-');
                        //fecha = 'Bloqueado:<br/>' + f[2]+'-'+f[1]+'-'+f[0];
                        uf_unidad_totales_disponible+=parseFloat(element.precio_uf); // X VENDER
                        if(tipo=='Departamento' || tipo=='Local'){
                            otros++;
                        }
                    }
                    else
                    {
                        //fecha = '';
                    }
                    
                });

                var sum_ufmts_vendido=0;
                var contador = 0;
                uf_unidad_otro.forEach( (v1,key1) =>{
                    if(uf_unidad_otro_u[key1]==0){
                        sum_ufmts_vendido+=0;
                    }else{
                        sum_ufmts_vendido+= parseFloat((v1.toFixed(0)/uf_unidad_otro_u[key1]).toFixed(2));
                        contador++;
                    }
                });

                if(contador==0){
                    var prom_vendido_m2_val = 0;
                }else{
                    var prom_vendido_m2_val = ((sum_ufmts_vendido/contador).toFixed(2));
                }

                var sum_ufmts_disponible=0;
                var contador2 = 0;
                uf_unidad_disponible.forEach( (v2,key2) =>{
                    if(uf_unidad_disponible_u[key2]==0){
                        sum_ufmts_disponible+=0;
                    }else{
                        sum_ufmts_disponible+= parseFloat((v2.toFixed(0)/uf_unidad_disponible_u[key2]).toFixed(2));
                        contador2++;
                    }
                });
                if(contador2==0){
                    var prom_x_vender_m2_val = 0;
                }else{
                    var prom_x_vender_m2_val = ((sum_ufmts_disponible/contador2).toFixed(2));
                }

                //$('.rendimiento').html('UF ' + formatoUF(uf_unidad_totales+uf_unidad_totales_disponible - uf_unidad_min_inmobiliario));

                if(uf_unidad_min_inmobiliario==0){
                    var rendimiento = 0;
                }else{
                    var rendimiento = ((((uf_unidad_totales+uf_unidad_totales_disponible)*100)/(uf_unidad_min_inmobiliario)).toFixed(2));
                }
                

                //--------------------------------------------------------
                $('#valor_total_unidades').append('<tr><td><b style="color:#716ACA" class="text-uppercase">'+nombre_proyecto+'</b></td><td align="right"><b style="color:#716ACA">'+total_unidades+'</b></td></tr>');
                $('#valor_total_min_inmobiliario').append('<tr><td><b style="color:#35A3F6" class="text-uppercase">'+nombre_proyecto+'</b></td><td align="right"><b style="color:#35A3F6">UF '+formatoUF(uf_unidad_min_inmobiliario)+'</b></td></tr>');
                $('#valor_promesas').append('<tr><td><b style="color:#35A3F6" class="text-uppercase">'+nombre_proyecto+'</b></td>'+
                                            '<td align="right"><b style="color:#35A3F6">'+promesas+'</b></td>'+
                                            '<td align="right"><b style="color:#35A3F6">'+(((promesas * 100) / total_unidades).toFixed(2))+'%</b></td></tr>');
                $('#valor_reservas').append('<tr><td><b style="color:#37C0A5" class="text-uppercase">'+nombre_proyecto+'</b></td>'+
                                            '<td align="right"><b style="color:#37C0A5">'+reservas+'</b></td>'+
                                            '<td align="right"><b style="color:#37C0A5">'+(((reservas * 100) / total_unidades).toFixed(2))+'%</b></td></tr>');
                $('#valor_disponibles').append('<tr><td><b style="color:#37C0A5" class="text-uppercase">'+nombre_proyecto+'</b></td>'+
                                                '<td align="right"><b style="color:#37C0A5">'+(disponibles + otros)+'</b></td>'+
                                                '<td align="right"><b style="color:#37C0A5">'+((((disponibles+otros) * 100) / total_unidades).toFixed(2))+'%</b></td></tr>');
                $('#porcentaje_cumplimiento').append('<tr><td><b style="color:#37C0A5" class="text-uppercase">'+nombre_proyecto+'</b></td><td align="right"><b style="color:#37C0A5">'+rendimiento+'%</b></td></tr>');
                $('#venta_total_esperado').append('<tr><td><b style="color:#37C0A5" class="text-uppercase">'+nombre_proyecto+'</b></td><td align="right"><b style="color:#37C0A5">UF '+formatoUF((uf_unidad_totales+uf_unidad_totales_disponible))+'</b></td></tr>');
                $('#valor_total_unidad_fecha').append('<tr><td><b style="color:#35A3F6" class="text-uppercase">'+nombre_proyecto+'</b></td><td align="right"><b style="color:#35A3F6">UF '+formatoUF(uf_unidad_totales)+'</b></td></tr>');
                $('#valor_total_salaventa').append('<tr><td><b style="color:#37C0A5" class="text-uppercase">'+nombre_proyecto+'</b></td><td align="right"><b style="color:#37C0A5">UF '+formatoUF(uf_unidad_totales_disponible)+'</b></td></tr>');
                $('#prom_x_vender_m2').append('<tr><td><b style="color:#37C0A5" class="text-uppercase">'+nombre_proyecto+'</b></td><td align="right"><b style="color:#37C0A5">'+prom_x_vender_m2_val+'</b></td></tr>');
                $('#prom_vendido_m2').append('<tr><td><b style="color:#37C0A5" class="text-uppercase">'+nombre_proyecto+'</b></td><td align="right"><b style="color:#37C0A5">'+prom_vendido_m2_val+'</b></td></tr>');


                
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
function formatoUF(monto) {
    //console.log(parseFloat(moneda).toFixed(2).replace('.', ",").replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1."));
    return parseFloat(monto).toFixed(0).replace('.', ",").replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1.");
}
function get_all_unidades(){
    var id_proyectos = $('#id_proyecto').val();

    $('#valor_total_unidades').html('');
    $('#valor_total_min_inmobiliario').html('');
    $('#valor_promesas').html('');
    $('#valor_reservas').html('');
    $('#valor_disponibles').html('');
    $('#porcentaje_cumplimiento').html('');
    $('#venta_total_esperado').html('');
    $('#valor_total_unidad_fecha').html('');
    $('#valor_total_salaventa').html('');
    $('#prom_x_vender_m2').html('');
    $('#prom_vendido_m2').html('');

    if(id_proyectos!=null){
        for(var i=0;i<id_proyectos.length;i++){
            cargar_unidades(id_proyectos[i]);
        }
    }
    
}
</script>
        