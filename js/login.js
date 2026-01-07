function msg(texto, texto2, tipo){
    switch(tipo){
        case 'success':
            var color = 'bg-success';
        break;
        case 'error':
            var color = 'bg-danger';
        break;
        case 'warning':
            var color = 'bg-warning';
        break;
        default:
            var color = 'bg-success';
        break;
    }
    Toastify({
        text: texto,
        className: color,  
        duration: 3000,
        newWindow: true,
        close: true,
        gravity: "top", // `top` or `bottom`
        position: "right", // `left`, `center` or `right`
        stopOnFocus: true, // Prevents dismissing of toast on hover
        onClick: function(){} // Callback after click
    }).showToast();
}

var login = {

    /* DATOS FORM - INICIAR SESION */
    modulo:'APIV1',
    metodo:'POST', // POST - GET
    vista_link:'iv_consolidado',
    /* DATOS FORM - RECUPERAR PASS */
    modulo2:'lib/modulos/recuperar_clave.php',
    metodo2:'POST', // POST - GET

    /* ESTRUCTURA HTML */
    div_usuario:'usuario',
    div_password:'pass',
    div_enter:'boton_ingresar',
    div_recuperar_pass:'recuperar_contrasena',

    /* MENSAJES */
    nombre_input_usuario:'usuario',
    nombre_input_pass:'contraseña',

    titulo_mensaje_error:'Faltan Datos',
    mensaje_error:'Debe ingresar el dato ',

    titulo_mensaje_error2:'Usuario / Contraseña erronea',
    mensaje_error2:'intentelo nuevamente.',

    titulo_exito:'Login Usuario',
    mensaje_exito:'usuario encontrado espere un momento',

    titulo_recuperar_clave: 'Ingrese su email.',
    titulo_validar_email:'Error en mail',
    mensaje_validar_email:'Debe ingresar un correo valido.',


    /* DATOS */
    estado_val:false,


    dato_usuario:'',
    dato_pass:'',
    dato_email:'',

    /* FUNCIONES */

    validar_datos:function(){

        if($.trim($('#'+this.div_usuario).val())=='')
        {
            msg(this.titulo_mensaje_error,this.mensaje_error+this.nombre_input_usuario,'warning');
            $('#'+this.div_usuario).focus();
            return false;
        }else if($.trim($('#'+this.div_password).val())==''){
            msg(this.titulo_mensaje_error,this.mensaje_error+this.nombre_input_pass,'warning');
            $('#'+this.div_password).focus();
            return false;
        }
        this.dato_usuario = $.trim($('#'+this.div_usuario).val());
        this.dato_pass = $.trim($('#'+this.div_password).val());

        return true;
    },
    iniciar_sesion:function(){
        this.estado_val = this.validar_datos();
        if(this.estado_val==true)
        {
            this.ingresar_datos();
        }
    },
    ingresar_datos:function(){

        var data = {};

        data.user = this.dato_usuario;
        data.pass = this.dato_pass;
        // data.id_usuario_login = user;

        var datos = {};
        datos.modulo = 'usuario';
        datos.metodo = 'login';
        datos.data = data;

        // Deshabilitar botón y mostrar cargando
        $('#'+this.div_enter).prop('disabled', true).html('Cargando...');

        $.ajax({
            type: this.metodo,
            url: this.modulo,
            data: datos,
            dataType: 'json',
            success: function(resp) {
                //console.log(resp);

                if(resp.estado==1){
                    sessionStorage.setItem("user_id", resp.usuario.id);
                    sessionStorage.setItem("user_id_tipo_usuario", resp.usuario.id_tipo_usuario);
                    sessionStorage.setItem("user_tipo_usuario_nombre", resp.usuario.tipo_usuario.nombre);
                    sessionStorage.setItem("user_nombre", resp.usuario.nombre);
                    sessionStorage.setItem("user_apellido_materno", resp.usuario.apellido_materno);
                    sessionStorage.setItem("user_apellido_paterno", resp.usuario.apellido_paterno);
                    sessionStorage.setItem("user_email", resp.usuario.email);
                    sessionStorage.setItem("user_usuario", resp.usuario.usuario);

                    msg(login.titulo_exito,login.mensaje_exito,'success');
                    if(resp.usuario.id_tipo_usuario==1){
                        window.location.href = 'iv_consolidado';
                    }else{
                        window.location.href = 'reservar';
                    }

                }else{
                    msg(login.titulo_mensaje_error2,login.mensaje_error2,'error');
                    // Rehabilitar botón
                    $('#'+login.div_enter).prop('disabled', false).html('Iniciar sesión');
                }
            },
            error: function() {
                msg(login.titulo_mensaje_error2,login.mensaje_error2,'error');
                // Rehabilitar botón en caso de error
                $('#'+login.div_enter).prop('disabled', false).html('Iniciar sesión');
            }
        })
    },
    init_login:function(){
        $(document).ready(function(){
            $('#'+login.div_usuario).focus();
            $('#'+login.div_enter).attr('onclick','login.iniciar_sesion()');
            $('#'+login.div_recuperar_pass).attr('onclick','login.recuperar_clave()');

            /* VALIDAMOS ENTER CUANDO ESTE EL MENSAJE */
            window.onkeydown = function(e){
                if(event.which==13){ // 13 = ENTER
                    login.estado_val = login.validar_datos();
                    if(login.estado_val==true){
                        login.ingresar_datos();
                    }
                }
            }
            /* FIN -  VALIDAMOS ENTER CUANDO ESTE EL MENSAJE */
        });
    },
    recuperar_clave:function(){

        this.dato_email = prompt(this.titulo_recuperar_clave);

        var emailReg = /^([\da-z_\.-]+)@([\da-z\.-]+)\.([a-z\.]{2,6})$/;
        if( !emailReg.test( this.dato_email ) ) {
            // mensaje.mensaje(this.titulo_validar_email,this.mensaje_validar_email,0);
            msg(this.titulo_validar_email,this.mensaje_validar_email,'error');
            return false;
        }

        // cargando.load(1);
        $.ajax({
            type: this.metodo2,
            url: this.modulo2,
            data: 'tipo=recuperar_mail&email='+this.dato_email,
            success: function(a) {
                //console.log(a);
                if(a==1){
                    //top.location.href = this.vista_link;
                    msg(this.titulo_exito,this.mensaje_exito,'');
                }
                else
                {
                    // mensaje.mensaje(this.titulo_mensaje_error2,this.titulo_mensaje_error2,0);
                    msg(this.titulo_mensaje_error2,this.titulo_mensaje_error2,'error');
                }
                // cargando.load(0);

            }
        })


    },
    getDatosUsuario: function(){

        $.ajax({
            type: this.metodo,
            url: this.modulo,
            dataType: "json",
            data: 'idfuncion=2',
            success: function(a) {
                $('.usuario_logeado_nombre').html(a.user);
            }
        })
    }
}

login.init_login();
