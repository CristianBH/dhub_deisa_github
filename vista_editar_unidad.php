<?php extract($_REQUEST);?>
<?php include('header.php');?>

<input id="id_hidden" type="hidden" name="" value="<?php echo $id; ?>">

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Editar unidad</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Inventario</a></li>
                            <li class="breadcrumb-item active">Editar unidad</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1">General</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Nº Unidad*</label>
                                    <input type="text" id="numeto_depto" class="form-control" placeholder=""> 
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tipología*</label>
                                    <input type="text" id="tipologia" class="form-control" placeholder=""> 
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tipo*</label>
                                    <select id="tipo" class="form-select">
                                        <option value="Departamento">Departamento</option>
                                        <option value="Bodega">Bodega</option>
                                        <option value="Estacionamiento">Estacionamiento</option>
                                        <option value="Local">Local</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Orientación</label>
                                    <input type="text" id="orientacion" class="form-control" placeholder="">
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Dormitorios</label>
                                    <input type="number" id="dormitorio" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Baños</label>
                                    <input type="number" id="bano" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Piso</label>
                                    <input type="number" id="piso" class="form-control" placeholder="">
                                </div>
                            </div>
                            

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Empresa*</label>
                                    <select name="id_empresa" id="id_empresa_edit" class="form-select"></select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Proyecto*</label>
                                    <select id="id_proyecto_edit" class="form-select id_proyecto">
                                        <option value="Departamento">Departamento</option>
                                        <option value="Bodega">Bodega</option>
                                        <option value="Estacionamiento">Estacionamiento</option>
                                        <option value="Local">Local</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1">Precios</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row gy-3">
                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Precio Venta</label>
                                    <input type="text" id="precio_uf" class="form-control" placeholder="">
                                </div>
                            </div> -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Precio Mínimo Broker</label>
                                    <input type="text" id="precio_broker" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Precio Mínimo Actual Inmobiliario</label>
                                    <input type="text" id="precio_minimo_inmobiliaria" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Precio Mínimo Original</label>
                                    <input type="text" id="precio_inmobiliaria" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Precio Lista</label>
                                    <input type="text" id="precio_lista" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">UF m<sup>2</sup></label>
                                    <input type="text" id="uf_mt2" class="form-control" placeholder="">
                                </div>
                            </div>
                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Venta 24D*</label>
                                    <select id="vta_financ_24d" class="form-select">
                                        <option value="No">No</option>
                                        <option value="Si">Si</option>
                                    </select>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1">Metraje</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Superficie Interior</label>
                                    <input type="number" id="sup_interio" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Superficie Terraza</label>
                                    <input type="number" id="sup_terraza" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Superficie Jardín</label>
                                    <input type="number" id="sup_jardin" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Superficie Azotea</label>
                                    <input type="number" id="sup_azotea" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Superficie útil</label>
                                    <input type="number" id="sup_util" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Superficie Loggia</label>
                                    <input type="number" id="sup_loggia" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Superficie Total</label>
                                    <input type="number" id="sup_total" class="form-control" placeholder="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1">Negocio</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Estado</label>
                                    <select id="estado_unidad" class="form-select"></select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Fecha Reserva</label>
                                    <input type="date" id="fecha_reserva" class="form-control mydatepicker" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Fecha Promesa</label>
                                    <input type="date" id="fecha_promesa" class="form-control mydatepicker" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Fecha Escritura</label>
                                    <input type="date" id="fecha_escritura" class="form-control mydatepicker" placeholder="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1">Sincronización</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">ID Urmeneta</label>
                                    <input type="text" id="id_urmeneta" class="form-control" placeholder=""> 
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">ID Mobysuite</label>
                                    <input type="text" id="id_mobysuite" class="form-control" placeholder=""> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <i>* Obligatorios</i>
                            </div>
                            <div class="col-6 text-end">
                                <a href="unidades" class="btn btn-secondary add-btn me-2"><i class="ri-close-line align-bottom me-1"></i> Cancelar</a>
                                <button onclick="guardar_edit()" type="button" class="btn btn-success add-btn"><i class="ri-save-3-line align-bottom me-1"></i> Guardar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
    <!-- container-fluid -->
</div>
<?php include('footer.php');?>

<script>
$("#Inventario").addClass("show");
$("#menu_unidades").addClass("active");
$("#menu_Inventario").addClass("active");
$("#menu_Inventario").attr("aria-expanded", "true");    

$(document).ready(function(){
    $('#id_empresa_edit').change(function() {
        var id = $('#id_empresa_edit option:selected').val()
        $('#id_empresa_activa').val(id);
        lista_proyecto_edit('');
    });

    lista_empresa_edit('id_empresa_edit', '', '');
    get_estados_unidad(1);
});
function lista_empresa_edit(div, id_empresa, id_proyecto) {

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

                lista_proyecto_edit(id_proyecto);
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
function lista_proyecto_edit(id_proyecto) {
    var id_empresa = $('#id_empresa_activa').val();
    var api = new Api('proyecto', 'ver_registros');

    var datos = {};
    datos.estado = 1;
    datos.id_empresa = id_empresa;

    api.request(datos,
        function(resp) {
            if (resp.estado == 1) {
                var selected = '';
                $(".id_proyecto").html('');
                var html = '';
                for (var key in resp.registros) {
                    if (resp.registros[key].id == id_proyecto) {
                        selected = 'selected';
                    } else{
                        selected = '';
                    }
                    html+='<option value="'+resp.registros[key].id+'" '+selected+'>'+resp.registros[key].nombre+'</option>';
                }
            } else {
                $(".id_proyecto").html('');
            }

            $(".id_proyecto").html(html);
        },
        function(resp) {
            console.log('------------------------------------');
            console.log(resp);
            console.log('------------------------------------');
        },
        'GET'
    );
}
function get_estados_unidad(get_edit_active){
    var datos = {};
    // datos.estado=1;
    var api = new Api("estado_unidad", "ver_registros");
    api.request(
        datos,
        function (resp) {
            //$('#nombre').val(resp.registros[0].nombre_broker);
            var html = '';
            for(var i=0;i<resp.registros.length;i++){
                html+='<option value="'+resp.registros[i].id+'">'+resp.registros[i].nombre+'</option>';
            }
            $('#estado_unidad').html(html); 
            if(get_edit_active==1){
                get_edit();    
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function get_edit(){
    var id = $('#id_hidden').val();
    var datos = {};
    datos.id=id;
    var api = new Api("unidad", "ver_registros_admin");
    api.request(
        datos,
        function (resp) {
            $('#id_urmeneta').val(resp.registros[0].id_urmeneta);               
            $('#id_mobysuite').val(resp.registros[0].id_mobysuite);              
            $('#id_proyecto').val(resp.registros[0].id_proyecto);               
            $('#numeto_depto').val(resp.registros[0].numeto_depto);              
            $('#tipologia').val(resp.registros[0].tipologia);                 
            $('#tipo').val(resp.registros[0].tipo);                      
            $('#nombre_cliente').val(resp.registros[0].nombre_cliente);            
            $('#mail_cliente').val(resp.registros[0].mail_cliente);              
            $('#telefono_cliente').val(resp.registros[0].telefono_cliente);          
            $('#id_negocio').val(resp.registros[0].id_negocio);                
            // $('#precio_uf').val(resp.registros[0].precio_uf);                 
            $('#uf_mt2').val(resp.registros[0].uf_mt2);                    
            // $('#vta_financ_24d').val(resp.registros[0].vta_financ_24d);            
            $('#precio_minimo_inmobiliaria').val(resp.registros[0].precio_minimo_inmobiliaria);
            //$('#precio_lista_original').val(resp.registros[0].precio_lista_original);     
            $('#precio_inmobiliaria').val(resp.registros[0].precio_inmobiliaria);       
            $('#precio_lista').val(resp.registros[0].precio_lista);              
            $('#precio_broker').val(resp.registros[0].precio_broker);              
            $('#estado_texto').val(resp.registros[0].estado_texto);              
            $('#piso').val(resp.registros[0].piso);                      
            $('#dormitorio').val(resp.registros[0].dormitorio);                
            $('#bano').val(resp.registros[0].bano);                      
            $('#orientacion').val(resp.registros[0].orientacion);               
            $('#sup_interio').val(resp.registros[0].sup_interio);               
            $('#sup_terraza').val(resp.registros[0].sup_terraza);               
            $('#sup_jardin').val(resp.registros[0].sup_jardin);                
            $('#sup_azotea').val(resp.registros[0].sup_azotea);                
            $('#sup_util').val(resp.registros[0].sup_util);                  
            $('#sup_loggia').val(resp.registros[0].sup_loggia);                
            $('#sup_total').val(resp.registros[0].sup_total);                 
            $('#fecha_reserva').val(resp.registros[0].fecha_reserva);             
            $('#fecha_promesa').val(resp.registros[0].fecha_promesa);             
            $('#fecha_escritura').val(resp.registros[0].fecha_escritura);           
            $('#estado_unidad').val(resp.registros[0].estado_unidad.id);     
            
            lista_empresa_edit('id_empresa_edit', resp.registros[0].proyecto.id_empresa, resp.registros[0].id_proyecto);
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function guardar_edit(){
    var id = $('#id_hidden').val();

    var id_urmeneta = $('#id_urmeneta').val();               
    var id_mobysuite = $('#id_mobysuite').val();              
    var id_proyecto = $('#id_proyecto_edit').val();               
    var numeto_depto = $('#numeto_depto').val();              
    var tipologia = $('#tipologia').val();                 
    var tipo = $('#tipo').val();                      
    // var nombre_cliente = $('#nombre_cliente').val();            
    // var mail_cliente = $('#mail_cliente').val();              
    // var telefono_cliente = $('#telefono_cliente').val();          
    // var id_negocio = $('#id_negocio').val();                
    // var precio_uf = $('#precio_uf').val();                 
    var uf_mt2 = $('#uf_mt2').val();                    
    // var vta_financ_24d = $('#vta_financ_24d').val();            
    var precio_minimo_inmobiliaria = $('#precio_minimo_inmobiliaria').val();
    //var precio_lista_original = $('#precio_lista_original').val();     
    var precio_inmobiliaria = $('#precio_inmobiliaria').val();       
    var precio_lista = $('#precio_lista').val();              
    var estado_texto = $("#estado_unidad option:selected").text();             
    var piso = $('#piso').val();                      
    var dormitorio = $('#dormitorio').val();                
    var bano = $('#bano').val();                      
    var orientacion = $('#orientacion').val();               
    var sup_interio = $('#sup_interio').val();               
    var sup_terraza = $('#sup_terraza').val();               
    var sup_jardin = $('#sup_jardin').val();                
    var sup_azotea = $('#sup_azotea').val();                
    var sup_util = $('#sup_util').val();                  
    var sup_loggia = $('#sup_loggia').val();                
    var sup_total = $('#sup_total').val();                 
    var fecha_reserva = $('#fecha_reserva').val();             
    var fecha_promesa = $('#fecha_promesa').val();             
    var fecha_escritura = $('#fecha_escritura').val();           
    var estado_unidad = $('#estado_unidad').val();  
    var precio_broker = $('#precio_broker').val();  

    if(numeto_depto==''){
        msg('Unidad','Debe ingresar el número de la unidad.','error');
        return;
    }
    if(tipologia==''){
        msg('Unidad','Debe ingresar la tipología de la unidad.','error');
        return;
    }

    if(fecha_reserva==''){
        fecha_reserva = '0000-00-00';
    }
    if(fecha_promesa==''){
        fecha_promesa = '0000-00-00';
    }
    if(fecha_escritura==''){
        fecha_escritura = '0000-00-00';
    }

    
    var datos = {};

    datos.id = id;               
    datos.id_urmeneta = id_urmeneta;               
    datos.id_mobysuite = id_mobysuite;              
    datos.id_proyecto = id_proyecto;               
    datos.numeto_depto = numeto_depto;              
    datos.tipologia = tipologia;                 
    datos.tipo = tipo;                      
    // datos.nombre_cliente = nombre_cliente;            
    // datos.mail_cliente = mail_cliente;              
    // datos.telefono_cliente = telefono_cliente;          
    // datos.id_negocio = id_negocio;                
    // datos.precio_uf = precio_uf;                 
    datos.uf_mt2 = uf_mt2;                    
    // datos.vta_financ_24d = vta_financ_24d;            
    datos.precio_minimo_inmobiliaria = precio_minimo_inmobiliaria;
    //datos.precio_lista_original = precio_lista_original;     
    datos.precio_inmobiliaria = precio_inmobiliaria;       
    datos.precio_lista = precio_lista;              
    datos.precio_broker = precio_broker;              
    datos.estado_texto = estado_texto;              
    datos.piso = piso;                      
    datos.dormitorio = dormitorio;                
    datos.bano = bano;                      
    datos.orientacion = orientacion;               
    datos.sup_interio = sup_interio;               
    datos.sup_terraza = sup_terraza;               
    datos.sup_jardin = sup_jardin;                
    datos.sup_azotea = sup_azotea;                
    datos.sup_util = sup_util;                  
    datos.sup_loggia = sup_loggia;                
    datos.sup_total = sup_total;                 
    datos.fecha_reserva = fecha_reserva;             
    datos.fecha_promesa = fecha_promesa;             
    datos.fecha_escritura = fecha_escritura;           
    datos.estado_unidad = estado_unidad;
    datos.bloqueo_sincro = 1;

    var api = new Api("unidad", "modificar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                msg('Editado correctamente.','success');
                if(parseInt(id_mobysuite)>0){
                    var bloq = false;
                    switch(parseInt(estado_unidad)){
                        case 1:
                            var text_estado_moby = 'DISPONIBLE';
                        break;
                        case 2:
                            var text_estado_moby = 'RESERVADO';
                        break;
                        case 5:
                            var text_estado_moby = 'RESERVADO';
                        break;
                        case 6:
                            var text_estado_moby = 'RESERVADO';
                        break;
                        case 8:
                            var text_estado_moby = 'RESERVADO';
                        break;
                        case 3:
                            var text_estado_moby = 'PROMESADO';
                        break;
                        case 4:
                            var text_estado_moby = 'ESCRITURADO';
                        break;
                        case 7:
                            var text_estado_moby = 'DISPONIBLE';
                            var bloq = true;
                        break;
                        case 8:
                            var text_estado_moby = 'DISPONIBLE';
                            var bloq = true;
                        break;
                    }
                    envio_mobysuite_cambio_estado(id_mobysuite, text_estado_moby, bloq);
                }
                setTimeout(() => {
                    top.location.href="unidades";
                }, 2000);
                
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
</script>
        