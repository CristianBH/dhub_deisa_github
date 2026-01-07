<?php include('header.php');?>
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Metas</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Metas</a></li>
                            <li class="breadcrumb-item active">Metas</li>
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
                        <div class="row">
                            <div class="col-md-3 mb10">
                                <label>Año</label>
                                <select id="ano_sel" class="form-select" onchange="cargarMetas()"></select>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th><b>PROYECTOS</b></th>
                                    <th>Enero</th>
                                    <th>Febrero</th>
                                    <th>Marzo</th>
                                    <th>Abril</th>
                                    <th>Mayo</th>
                                    <th>Junio</th>
                                    <th>Julio</th>
                                    <th>Agosto</th>
                                    <th>Septiembre</th>
                                    <th>Octubre</th>
                                    <th>Noviembre</th>
                                    <th>Diciembre</th>
                                </tr>
                            </thead>
                            <tbody id="lista_proyectos"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        
                        

    </div>
    <!-- container-fluid -->
</div>
<?php include('footer.php');?>

<script>
var proyectos_ = [];
$('.icon-close').trigger('click');
$(document).ready(function(){
    var date = new Date();
    var year = parseInt(date.getFullYear());

    $('#ano_sel').html('');

    for (let index = (year-5); index <= (year+1); index++) {
        var sel = '';
        if(index==year)
        sel = 'selected';
        $('#ano_sel').prepend(`<option value='${index}' ${sel}>${index}</option>`);
    }

    cargarProyectos();

});

function cargarProyectos(){

    var api = new Api('proyecto', 'ver_registros');

    var datos = {};
    datos.estado = 1;

    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                proyectos_ = resp.registros;
              $('#lista_proyectos').html('');
              resp.registros.forEach(e => {

                var html = `
                    <tr>
                        <td valign="middle">${e.nombre}</td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_1" data-idproyecto="${e.id}" data-mes="1"></td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_2" data-idproyecto="${e.id}" data-mes="2"></td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_3" data-idproyecto="${e.id}" data-mes="3"></td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_4" data-idproyecto="${e.id}" data-mes="4"></td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_5" data-idproyecto="${e.id}" data-mes="5"></td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_6" data-idproyecto="${e.id}" data-mes="6"></td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_7" data-idproyecto="${e.id}" data-mes="7"></td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_8" data-idproyecto="${e.id}" data-mes="8"></td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_9" data-idproyecto="${e.id}" data-mes="9"></td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_10" data-idproyecto="${e.id}" data-mes="10"></td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_11" data-idproyecto="${e.id}" data-mes="11"></td>
                        <td valign="middle"><input type="number" class="form-control form-control-sm input-meta" value="0" onchange="guararMetas(this)" id="p${e.id}_12" data-idproyecto="${e.id}" data-mes="12"></td>                    
                    </tr>
                `;

                $('#lista_proyectos').append(html);
                
              });

              cargarMetas();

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

function cargarMetas(){
    $('.input-meta').val(0);
    var ano_sel = $('#ano_sel').val();
    var api = new Api('proyecto_meta', 'ver_registros');
    var datos = {};
    datos.estado = 1;
    datos.ano = ano_sel;
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
              resp.registros.forEach(e => {
                    $(`#p${e.id_proyecto}_${e.mes}`).val(e.cantidad);
              });
            }else{
                $('.input-meta').val(0);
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

function guararMetas(element){
    var ano_sel = $('#ano_sel').val();

    var api = new Api('proyecto_meta', 'ingresar_modificar');

    var datos = {};
    datos.estado = 1;
    datos.ano = ano_sel;
    datos.mes = element.dataset.mes;
    datos.id_proyecto = element.dataset.idproyecto;
    datos.cantidad = element.value;

    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                msg('Editado correctamente.','success');
            }
        },
        function(resp) {
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'POST'
    );
}    
</script>

        