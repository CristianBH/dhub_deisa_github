<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg">

    <head>
        
        <meta charset="utf-8" />
        <title>Dhub - Deisa</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesbrand" name="author" />

        <base href="https://deisa.dhub.cl/">

        <!-- App favicon -->
        <link rel="shortcut icon" href="favicon.ico">

        <!-- Layout config Js -->
        <script src="assets/js/layout.js"></script>
        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />
        <!-- custom Css-->
        <link href="css/custom.min.css" rel="stylesheet" type="text/css" />


    </head>

    <body>
        <input type="hidden" id="token_hidden" value="<?php echo $_GET['token'];?>">
        <div class="auth-page-wrapper pt-5">
            <!-- auth page bg -->
            <div class="auth-one-bg-position auth-one-bg"  id="auth-particles">
                <div class="bg-overlay"></div>
                
                <div class="shape">
                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
                        <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                    </svg>
                </div>
            </div>

            <!-- auth page content -->
            <div class="auth-page-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-center mt-sm-5 mb-4 text-white-50">
                                <div>
                                    <a href="login" class="d-inline-block auth-logo">
                                        <img src="images/logoBlanco.svg" alt="" height="50">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->

                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-6 col-xl-5">
                            <div class="card mt-4">
                            
                                <div class="card-body p-4"> 
                                    <div class="text-center mt-2">
                                        <h5 class="text-primary">Crear nueva contraseña</h5>
                                        <p class="text-muted">Debe ingresar su nueva contraseña y la confirmación</p>
                                    </div>
                                    <div class="p-2">
                                        <div>
                                            <div class="mb-3">
                                                <label class="form-label" for="password-input">Contraseña</label>
                                                <div class="position-relative auth-pass-inputgroup">
                                                    <input type="password" class="form-control pe-5 password-input" onpaste="return false" placeholder="Ingresar contraseña" id="password-input" aria-describedby="passwordInput" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required>
                                                    <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none shadow-none text-muted password-addon" type="button"
                                                        id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                                </div>
                                                <div id="passwordInput" class="form-text">Debe tener al menos 8 caracteres.</div>
                                            </div>
                    
                                            <div class="mb-3">
                                                <label class="form-label" for="confirm-password-input">Confirmar contraseña</label>
                                                <div class="position-relative auth-pass-inputgroup mb-3">
                                                    <input type="password" class="form-control pe-5 password-input" onpaste="return false" placeholder="Confirmar contraseña" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" id="confirm-password-input" required>
                                                    <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none shadow-none text-muted password-addon" type="button" id="confirm-password-input"><i class="ri-eye-fill align-middle"></i></button>
                                                </div>
                                            </div>

                                            <div id="password-contain" class="p-3 bg-light mb-2 rounded">
                                                <h5 class="fs-13">La contraseña debe contener:</h5>
                                                <p id="pass-length" class="invalid fs-12 mb-2">Mínimo <b>8 caracteres</b></p>
                                                <p id="pass-lower" class="invalid fs-12 mb-2">Al menos una <b>minúscula</b> (a-z)</p>
                                                <p id="pass-upper" class="invalid fs-12 mb-2">Al menos <b>mayúscula</b> (A-Z)</p>
                                                <p id="pass-number" class="invalid fs-12 mb-0">Al menos un <b>número</b> (0-9)</p>
                                            </div>
                                            
                                            <div class="text-center mt-4">
                                                <button onclick="cambiar_pass()" class="btn btn-success w-100">Cambiar contraseña</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end card body -->
                            </div>
                            <!-- end card -->

                            <div class="mt-4 text-center">
                                <p class="mb-0">Espera, recuerdo mi contraseña...<a href="login" class="fw-semibold text-primary text-decoration-underline"> clic aquí </a> </p>
                            </div>

                        </div>
                    </div>
                    <!-- end row -->

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-center mt-sm-5 mb-4 text-white-50">
                                <div>
                                    <a href="login" class="d-inline-block auth-logo">
                                        <img src="images/logo_dhub.png" alt="" height="35">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <!-- end container -->
            </div>
            <!-- end auth page content -->

            <!-- footer -->
            <footer class="footer">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-center">
                                <script>document.write(new Date().getFullYear())</script> © Desarrollado por <a href="https://bhstudios.com/" target="_blank"><img src="images/logo_bh_.svg" height="12" alt=""></a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- end Footer -->
        </div>
        <!-- end auth-page-wrapper -->

        <!-- JAVASCRIPT -->
        <script src="assets/libs/jquery/jquery.min.js"></script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>
        <script src="assets/libs/feather-icons/feather.min.js"></script>
        <script src="assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
        <script src="assets/js/plugins.js"></script>

        <!-- particles js -->
        <script src="assets/libs/particles.js/particles.js"></script>
        
        <!-- particles app js -->
        <script src="assets/js/pages/particles.app.js"></script>
        <script src="assets/js/pages/passowrd-create.init.js"></script>

        <script src="js/api.js"></script>
        <script>
        $(document).ready(function(){
            Array.from(document.querySelectorAll(".auth-pass-inputgroup")).forEach(function (item) {
                Array.from(item.querySelectorAll(".password-addon")).forEach(function (subitem) {
                    subitem.addEventListener("click", function (event) {
                        var passwordInput = item.querySelector(".password-input");
                        if (passwordInput.type === "password") {
                            passwordInput.type = "text";
                        } else {
                            passwordInput.type = "password";
                        }
                    });
                });
            });
        }); 
        function cambiar_pass(){
            var pass1 = $('#password-input').val();
            var pass2 = $('#confirm-password-input').val();
            var token = $('#token_hidden').val();

            var check1 = $("#pass-length").hasClass("valid");
            var check2 = $("#pass-lower").hasClass("valid");
            var check3 = $("#pass-upper").hasClass("valid");
            var check4 = $("#pass-number").hasClass("valid");

            if(pass1==''){
                $('#password-input').focus();
                msg('Debe ingresar la contraseña.','error');
                return;
            }

            if(check1 && check2 && check3 && check4){
                
            }else{
                msg('La contraseña no cumple con los requisitos.','error');
                return;
            }

            if(pass2==''){
                $('#confirm-password-input').focus();
                msg('Debe confirmar la contraseña.','error');
                return;
            }

            if(pass2!=pass1){
                $('#confirm-password-input').focus();
                msg('La confirmación no coincide.','error');
                return;
            }

            var datos = {};
            datos.token = token;
            datos.password = pass1;
            var api = new Api("usuario", "edit_pass");
            api.request(
                datos,
                function (resp) {
                    if(resp.estado == 1){
                        msg('Contraseña cambiada correctamente.','success');
                        setTimeout(() => {
                            top.location.href="login";
                        }, 2000);
                    }else{
                        msg('La información es inválida o el token ha caducado.','error');
                    }
                },
                function (resp) { 
                    //console.log(resp); 
                },
                "POST"
            );
        }
        function msg(texto, tipo){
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
        </script>
    </body>

</html>