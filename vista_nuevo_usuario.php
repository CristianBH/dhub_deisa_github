<?php include('header.php');?>


<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Nuevo usuario</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Usuario</a></li>
                            <li class="breadcrumb-item active">Nuevo usuario</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-md-flex align-items-center">
                            <h5 class="card-title mb-3 mb-md-0 flex-grow-1"></h5>
                            <div class="flex-shrink-0">
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="usuarios" class="btn btn-secondary add-btn me-2"><i class="ri-close-line align-bottom me-1"></i> Cancelar</a>
                                    <button onclick="guardar_insert()" type="button" class="btn btn-success add-btn"><i class="ri-save-3-line align-bottom me-1"></i> Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Nombre*</label>
                                    <input type="text" id="nombre" class="form-control" placeholder=""> 
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Apellido*</label>
                                    <input type="text" id="apellido" class="form-control" placeholder=""> 
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Rut</label>
                                    <input type="text" id="rut" class="form-control rut_mask" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Email*</label>
                                    <input type="email" id="email" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Usuario*</label>
                                    <input type="text" id="usuario" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Teléfono</label>
                                    <input type="tel" id="telefono" class="form-control telefono_mask" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Tipo de usuario</label>
                                    <select id="tipo_usuario" class="form-select"></select>
                                </div>
                            </div>

                            <hr>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Contraseña*</label>
                                    <input type="text" id="pass1" class="form-control" placeholder="*******">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Repetir Contraseña*</label>
                                    <input type="text" id="pass2" class="form-control" placeholder="*******">
                                </div>
                            </div>
                            
                        </div>
                        <div class="row mt-5">
                            <div class="col-md-6">
                                <i>* Obligatorios</i>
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
$("#Usuario").addClass("show");
$("#menu_nuevo_usuario").addClass("active");
$("#menu_Usuario").addClass("active");
$("#menu_Usuario").attr("aria-expanded", "true");   

$(document).ready(function(){
    $('.telefono_mask').mask('(+00) 0 0000 0000');
    $(".rut_mask").mask("00.000.000-h", { reverse: true, translation: { "h": { pattern: /[0-9|k]/, optional: false } } });
    get_tipo_usuario();
});
function get_tipo_usuario(){
    var datos = {};
    datos.estado=1;
    var api = new Api("tipo_usuario", "ver_registros");
    api.request(
        datos,
        function (resp) {
            if(resp.estado==1){
                var html = '';
                for(var i=0;i<resp.registros.length;i++){
                    html+='<option value="'+resp.registros[i].id+'">'+resp.registros[i].nombre+'</option>';
                }
                $('#tipo_usuario').html(html); 
            }else{
                msg('No existen tipos de usuario disponibles','error');
            }
        },
        function (resp) { 
            //console.log(resp); 
        },
        "GET"
    );
}
function guardar_insert(){
    var nombre = $('#nombre').val();
    var apellido = $('#apellido').val();
    var rut = $('#rut').val();
    var email = $('#email').val();
    var usuario = $('#usuario').val();
    var telefono = $('#telefono').val();
    var tipo_usuario = $('#tipo_usuario').val();
    var pass1 = $('#pass1').val();
    var pass2 = $('#pass2').val();

    if(nombre==''){
        $('#nombre').focus();
        msg('Debe ingresar el nombre.','error');
        return;
    }
    if(apellido==''){
        $('#apellido').focus();
        msg('Debe ingresar el apellido.','error');
        return;
    }
    if(rut==''){
        $('#rut').focus();
        msg('Debe ingresar el RUT.','error');
        return;
    }
    if(!Rut(rut)){
        $('#rut').focus();
        return;
    }
    if(email==''){
        $('#email').focus();
        msg('Debe ingresar el email.','error');
        return;
    }
    if(validarEmail(email)){
        $('#email').focus();
        msg('Debe ingresar un email válido.','error');
        return;
    }
    if(usuario==''){
        $('#usuario').focus();
        msg('Debe ingresar el usuario.','error');
        return;
    }
    if(pass1==''){
        $('#pass1').focus();
        msg('Debe ingresar la contraseña.','error');
        return;
    }
    if(pass2==''){
        $('#pass2').focus();
        msg('Debe repetir la contraseña.','error');
        return;
    }
    if(pass2!=pass1){
        $('#pass2').focus();
        msg('La contraseña no coincide.','error');
        return;
    }
    
    var datos = {};
    datos.nombre = nombre;
    datos.apellido = apellido;
    datos.rut = rut;
    datos.email = email;
    datos.telefono = telefono;
    datos.tipo_usuario = tipo_usuario;
    datos.usuario = usuario;
    datos.password = pass1;
    var api = new Api("broker", "ingresar");
    api.request(
        datos,
        function (resp) {
            if(resp.estado == 1){
                msg('Ingresado correctamente.','success');
                top.location.href="usuarios";
            }else{
                if(resp.estado == 2){
                    $('#usuario').focus();
                    msg('El nombre de usuario ya existe.','error');
                }else{
                    msg('Intentelo nuevamente más tarde.','error');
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