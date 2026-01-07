<?php include('header.php');?>
<link rel="stylesheet" href="css/plugins.bundle.css" type="text/css" />

<div id="modal_confirmacion" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" style="display: none;">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="mySmallModalLabel">Aceptar cambios</h4> 
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="size20"><b>Al aceptar se modificarán los datos subidos previamente.</b></p>
                <p class="size20">¿Está seguro de realizar esta modificación?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="confirmar()" class="btn btn-success waves-effect" id="btn_confimar_mod">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="id_empresa_activa" value="0">
<input type="hidden" name="nombre_archivo" id="nombre_archivo" value>
<input type="hidden" name="extension_archivo" id="extension_archivo" value>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Importar precio broker</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Inventario</a></li>
                            <li class="breadcrumb-item active">Unidades</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="card">
            <div class="card-body">
                <form action="#" class="form-steps" autocomplete="off">
                    <div class="step-arrow-nav mb-4">
                        <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="steparrow1" type="button" role="tab">Carga</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="steparrow2" type="button" role="tab">Visualización/Confirmación</button>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="steparrow1-info" role="tabpanel">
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
                                                    <div class="col text-end">
                                                        <button class="btn btn-info" onclick="descargar_base()"><i class="ri-download-2-line"></i> Descargar archivo base</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <!-- <div id="contenedor_upload">
                                        <form method="post" enctype="multipart/form-data" class="dropzone dz-clickable dropzone-previews" id="upload1">
                                            <div class="dz-default dz-message">
                                                <span>Añade archivos haciendo clic o moviendo los archivos al area activa.</span>
                                            </div>
                                        </form>

                                    </div> -->
                                    <form class="dropzone" id="upload1">
                                        <div class="fallback"><input name="file" type="file" multiple /></div>
                                        <div class="dz-message needsclick">
                                            <div class="mb-3">
                                                <i class="display-4 text-muted ri-upload-cloud-2-fill"></i>
                                            </div>

                                            <h4>Soltar el archivo aquí</h4>
                                        </div>
                                    </form>
                                </div>
                            </div>


                        </div>

                        <div class="tab-pane fade" id="steparrow2-info" role="tabpanel">
                            <div class="tabla-con-scroll" id="datos_excel"></div>
                            <hr>
                            <div class="col-md-12 mt10 d-flex" style="justify-content: space-between;">
                                <button class="btn btn-info" onclick="anterior_paso()">Atrás</button>
                                <button class="btn btn-success" onclick="pre_confirmar()">Confirmar</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>

    </div>
    <!-- container-fluid -->
</div>
<?php include('footer.php');?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.1/xlsx.full.min.js"></script>
<script src="assets/libs/dropzone/dropzone-min.js"></script>

<script>
$("#Inventario").addClass("show");
$("#menu_unidades").addClass("active");
$("#menu_Inventario").addClass("active");
$("#menu_Inventario").attr("aria-expanded", "true");   

var ruta_archivo = 'importar_excel/';
var data_excel,unidades_actuales;
$(document).ready(function(){
    $('#id_proyecto').change(function() {
        localStorage.setItem('id_proyecto', $('#id_proyecto').val());
    });

    $('#id_empresa').change(function() {
        localStorage.setItem('id_empresa', $('#id_empresa').val());
        $('#id_empresa_activa').val($('#id_empresa option:selected').val());
        lista_proyecto('id_proyecto');
    });
    lista_empresa('id_empresa', 0);

    $("#upload1").dropzone({   
        url: "lib/upload_excel_broker.php",
        paramName: "file", // The name that will be used to transfer the file
        maxFilesize: 100, // MB
        addRemoveLinks: true,
        autoProcessQueue: true,
        acceptedFiles: '.xls,.XLS,.xlsx,.XLSX',
        dictInvalidFileType: 'Este tipo de archivo no es soportado.',
        clickable: true,
        parallelUploads: 100,
        maxFiles: 1,
        dictRemoveFile: 'Eliminar',
        dictMaxFilesExceeded: 'Has superado el maximo de archivos (100 archivos)',
        dictDefaultMessage: 'Añade archivos haciendo clic o moviendo los archivos al area activa.',
        init: function () {
            var myDropzone = this;

            myDropzone.on("addedfile", function (file) {

                if (validar_ext(file.type)) {
                    msg("Debe selecciona una excel ext xls, xlsx o csv","warning");
                    myDropzone.removeFile(file);
                } else {
                    //msg("Subiendo Archivo, espere un momento","success");
                    myDropzone.processQueue();
                }
            });

            myDropzone.on("success", function(file, response) {
                // Aseguramos que se cargue el archivo correctamente utilizando FileReader
                const reader = new FileReader();
                
                // Cuando el archivo se haya cargado, procesamos los datos
                reader.onload = function(e) {
                    const data = e.target.result;
                
                    // Usamos SheetJS para leer el archivo
                    const workbook = XLSX.read(data, {
                        type: 'binary'
                    });
                
                    // Supongamos que el archivo tiene solo una hoja (puedes adaptar esto según tu necesidad)
                    const sheetName = workbook.SheetNames[0];  // Primer nombre de hoja
                    const sheet = workbook.Sheets[sheetName];  // Hoja en sí
                
                    
                    // Convertimos la hoja de Excel a formato JSON
                    const jsonData = XLSX.utils.sheet_to_json(sheet, {defval: ""});
                    traerUnidadesActuales(jsonData);
                };
                
                // Aquí es donde se lee el archivo que fue cargado por Dropzone
                reader.readAsBinaryString(file);  // Leemos el archivo binario

            });

            myDropzone.on("complete", function (file) {
                
                resp = JSON.parse(file.xhr.response);

                if(resp.estado==1) {
                    var nombre_archivo_subido = resp.file;

                    if (nombre_archivo_subido != '0') {

                        //$('#upload1').attr('src', ruta_archivo + nombre_archivo_subido);
                        msg("Archivo cargado", "success");
                        var ruta_archivo_subido = ruta_archivo + nombre_archivo_subido;

                        $('#nombre_archivo').val(nombre_archivo_subido);
                        $('#extension_archivo').val(ruta_archivo);

                        siguiente_paso();

                    } else {
                        //$('#upload1').attr('src', '');
                        msg("Error Upload", "danger");
                    }

                    myDropzone.removeFile(file);
                }else{
                    msg("Problema al subir el archivo","danger");
                }
            });

        }

    });
});
function descargar_base(){
    var id_proyecto = $('#id_proyecto').val();
    if(id_proyecto==''){
        msg('Debe seleccionar un proyecto.','error');
    }else{
        window.open('API/unidad/reporteBrokerPrecioUnidades/'+id_proyecto);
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
                lista_proyecto('id_proyecto');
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
function lista_proyecto(div) {
    var id_empresa = $('#id_empresa_activa').val();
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
                // $("#"+div).append('<option value="">Todos los proyectos</option>');
                for (var key in resp.registros) {
                    if(localStorage.getItem('id_proyecto')==resp.registros[key].id){
                        selected = 'selected';
                        id_proyecto_activo = localStorage.getItem('id_proyecto');
                        fecha_inicio = resp.registros[key].inicio_venta;
                    }else{
                        selected = '';
                    }

                    $("#"+div).append('<option value="' + resp.registros[key].id + '" '+selected+'>' + resp.registros[key].nombre + "</option>");
                }
            } else {
                $("#" + div).html('');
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
function validar_ext(namefile){
    var ext = ['application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet','text/x-csv'];
    var estado = 0;
    if(ext.indexOf(namefile)==-1){
        estado = 1;
    }else{
       estado = 0;
    }
    return estado;
}
function anterior_paso(){
    $('.nav-link').removeClass('active');
    $('#steparrow1').addClass('active');

    $('.tab-pane').removeClass('active');
    $('.tab-pane').removeClass('show');
    $('.tab-pane').eq(0).addClass('active');
    $('.tab-pane').eq(0).addClass('show');
}
function siguiente_paso(){
    $('.nav-link').removeClass('active');
    $('#steparrow2').addClass('active');


    $('.tab-pane').removeClass('active');
    $('.tab-pane').removeClass('show');
    $('.tab-pane').eq(1).addClass('active');
    $('.tab-pane').eq(1).addClass('show');
}
function traerUnidadesActuales(data){
    var api = new Api('unidad', 'verRegistro_precio');
    var datos = {};

    datos.id_proyecto = $('#id_proyecto').val();

    api.request(datos,
        function(resp) {
            unidades_actuales = resp.registros;
            generateTable(data);
        },
        function(resp) {

        },
        'GET'
    );
}
function generateTable(data) {
    
    data_excel = data;
    const tableContainer = document.getElementById("datos_excel");
    tableContainer.innerHTML = "";
    if (data.length === 0) {
        tableContainer.innerHTML = "<p>No hay datos para mostrar.</p>";
        return;
    }
  
    // Creamos la tabla
    const table = document.createElement("table");
    table.classList.add("table");
    table.classList.add("table-sm");
    table.classList.add("table-bordered");
    table.classList.add("table-striped");
    var columna = 0;
    var id_unidad = 0;

    // Creamos la cabecera de la tabla (headers)
    const header = table.createTHead();
    const headerRow = header.insertRow(0);
    Object.keys(data[0]).forEach((key, index) => {
        const cell = headerRow.insertCell(index);
        cell.textContent = key;
        columna = index;
    });
    const cell = headerRow.insertCell(columna + 1);
    cell.textContent = 'Precio Broker Anterior';
  
    // Creamos el cuerpo de la tabla con los datos
    const tbody = table.createTBody();
    data.forEach((rowData) => {
        const row = tbody.insertRow();
        //console.log(rowData)
        Object.values(rowData).forEach((value, index) => {
            const cell = row.insertCell(index);
            cell.textContent = value;
            cell.id = "header-col-" + index; // ID basado en el índice de la columna
            columna = index;
            id_unidad = rowData.Id;
        });
        unidades_actuales.forEach(function(element){
            if(id_unidad == element.id){
                const cell = row.insertCell(columna + 1);
                cell.textContent = element.precio_broker;
            }
        });
    });

    tableContainer.appendChild(table);
}
function pre_confirmar(){
    $('#modal_confirmacion').modal('show');
}
function confirmar(){
    var api = new Api('unidad', 'modificar_precio');
    var datos = {};
    datos.data_excel = data_excel;
    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                msg('Registros modificados correctamente', 'success');
                cargar_archivo();                
            } else {
                msg('Problemas al modificar los registros', 'error');
            }
        },
        function(resp) {

        },
        'POST'
    );
}
function cargar_archivo() {

    var api = new Api('archivo', 'registrar');
    var datos = {};

    datos.tipo = 2;
    datos.cantidad_total = 0;
    datos.cantidad_procesada = 0;
    datos.porcentaje = 0;
    datos.file = $('#nombre_archivo').val();
    datos.estado = 1;

    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                msg('Archivo Cargado.', 'success');
                $('#modal_confirmacion').modal('hide');
                setTimeout(function(){
                    top.location.href="unidades";
                },3000);
            } else {
                msg('Problemas al cargar el archivo, vuelva a intentarlo.', 'error');
            }

        },
        function(resp) {

        },
        'POST'
    );

}
</script>        