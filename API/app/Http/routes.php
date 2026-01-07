<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

Route::any('/', function () {

    $datos = array();

    $datos['status'] = array(
        'codigo'=> 405,
        'msg'   => 'Módulo no existe, vuelva intentarlo'
    );


    return response($datos)->header('Content-Type', 'application/json');
});


/** BROKER */
Route::post('/broker/ingresar','BrokerController@ingresar')->middleware('cors');//->middleware('checkJwt');
Route::post('/broker/modificar','BrokerController@modificar')->middleware('cors');//->middleware('checkJwt');
Route::get('/broker/ver_registros','BrokerController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::post('/broker/estado','BrokerController@estado')->middleware('cors');//->middleware('checkJwt');
Route::post('/broker/eliminar','BrokerController@eliminar')->middleware('cors');//->middleware('checkJwt');
Route::get('/broker/ver_broker_asignacion','BrokerController@verBrokerAsignacion')->middleware('cors');//->middleware('checkJwt');

/** PROMOCION */
Route::get('/promocion/ver_registros','PromocionController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::get('/promocion/ver_registro','PromocionController@verRegistro')->middleware('cors');//->middleware('checkJwt');
Route::get('/promocion/costos_por_mes','PromocionController@costosPorMes')->middleware('cors');//->middleware('checkJwt');
Route::get('/promocion/costos_por_mes_ano','PromocionController@costosPorAnioPorMes')->middleware('cors');//->middleware('checkJwt');
Route::post('/promocion/ingresar','PromocionController@ingresar')->middleware('cors');//->middleware('checkJwt');
Route::post('/promocion/modificar','PromocionController@modificar')->middleware('cors');//->middleware('checkJwt');
Route::post('/promocion/estado','PromocionController@estado')->middleware('cors');//->middleware('checkJwt');
Route::post('/promocion/eliminar','PromocionController@eliminar')->middleware('cors');//->middleware('checkJwt');

/** CONDICION COMERCIAL */
Route::get('/condicion_comercial/ver_registros','CondicionComercialController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::get('/condicion_comercial/ver_registro','CondicionComercialController@verRegistro')->middleware('cors');//->middleware('checkJwt');
Route::get('/condicion_comercial/ver_registro_broker','CondicionComercialController@verRegistrosBroker')->middleware('cors');//->middleware('checkJwt');
Route::post('/condicion_comercial/ingresar','CondicionComercialController@ingresar')->middleware('cors');//->middleware('checkJwt');
Route::post('/condicion_comercial/modificar','CondicionComercialController@modificar')->middleware('cors');//->middleware('checkJwt');
Route::post('/condicion_comercial/estado','CondicionComercialController@estado')->middleware('cors');//->middleware('checkJwt');
Route::post('/condicion_comercial/eliminar','CondicionComercialController@eliminar')->middleware('cors');//->middleware('checkJwt');

/** UNIDAD */
Route::post('/unidad/ingresar','UnidadController@ingresar')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad/modificar','UnidadController@modificar')->middleware('cors');//->middleware('checkJwt');
Route::get('/unidad/ver_registros','UnidadController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::get('/unidad/ver_registros_admin','UnidadController@verRegistrosAdmin')->middleware('cors');//->middleware('checkJwt');
Route::get('/unidad/ver_registro','UnidadController@verRegistro')->middleware('cors');//->middleware('checkJwt');
Route::get('/unidad/ver_tipos','UnidadController@verTipos')->middleware('cors');//->middleware('checkJwt');
Route::get('/unidad/ver_tipologias','UnidadController@verTipologias')->middleware('cors');//->middleware('checkJwt');
Route::get('/unidad/ver_orientaciones','UnidadController@verOrientaciones')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad/ajustar_precio','UnidadController@ajustarPrecio')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad/asignar_broker','UnidadController@asignarBroker')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad/estado','UnidadController@estado')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad/estadobloq','UnidadController@estadoBloq')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad/estadobloq_masivo','UnidadController@estadoBloqMasivo')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad/estado_unidad','UnidadController@estadoUnidad')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad/eliminar','UnidadController@eliminar')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad/cambiar_precio_min_inmobiliario','UnidadController@cambiarPrecioMinInmobiliario')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad/modificar_precio','UnidadController@modificarPrecio')->middleware('cors');//->middleware('checkJwt');
Route::get('/unidad/verRegistro_precio','UnidadController@verRegistro_precio')->middleware('cors');//->middleware('checkJwt');


/** UNIDAD */
// Route::post('/unidad/registrar','UnidadController@registrar')->middleware('cors');//->middleware('checkJwt');
// Route::post('/unidad/modificar','UnidadController@modificar')->middleware('cors');//->middleware('checkJwt');;
// Route::get('/unidad/ver_registros','UnidadController@verRegistros')->middleware('cors');//->middleware('checkJwt');
// Route::get('/unidad/ver_registro','UnidadController@verRegistro')->middleware('cors');//->middleware('checkJwt');
// Route::post('/unidad/estado','UnidadController@estado')->middleware('cors');//->middleware('checkJwt');
// Route::post('/unidad/estado_unidad','UnidadController@estadoUnidad')->middleware('cors');//->middleware('checkJwt');
// Route::post('/unidad/get_reservas','UnidadController@GetUnidadesReserva')->middleware('cors');//->middleware('checkJwt');
// Route::post('/unidad/get_promesas','UnidadController@GetUnidadesPromesas')->middleware('cors');//->middleware('checkJwt');

// Route::post('/unidad/ver_registros_post','UnidadController@verRegistros')->middleware('cors');//->middleware('checkJwt');


/** ESTADO UNIDAD */
Route::post('/estado_unidad/registrar','EstadoUnidadController@registrar')->middleware('cors');//->middleware('checkJwt');
Route::post('/estado_unidad/modificar','EstadoUnidadController@modificar')->middleware('cors');//->middleware('checkJwt');
Route::get('/estado_unidad/ver_registros','EstadoUnidadController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::get('/estado_unidad/ver_registro','EstadoUnidadController@verRegistro')->middleware('cors');//->middleware('checkJwt');
Route::post('/estado_unidad/estado','EstadoUnidadController@estado')->middleware('cors');//->middleware('checkJwt');

/** RESERVAS */
Route::post('/reserva/ingresar','ReservaController@ingresar')->middleware('cors');//->middleware('checkJwt');
Route::post('/reserva/modificar','ReservaController@modificar')->middleware('cors');//->middleware('checkJwt');
Route::post('/reserva/anular','ReservaController@anular')->middleware('cors');//->middleware('checkJwt');
Route::post('/reserva/estado','ReservaController@estado')->middleware('cors');//->middleware('checkJwt');
Route::post('/reserva/estado_admin','ReservaController@estadoAdmin')->middleware('cors');//->middleware('checkJwt');
Route::post('/reserva/rechazar','ReservaController@rechazar')->middleware('cors');//->middleware('checkJwt');
Route::post('/reserva/dscto24d','ReservaController@dscto24d')->middleware('cors');//->middleware('checkJwt');
Route::post('/reserva/arriendo','ReservaController@arriendo')->middleware('cors');//->middleware('checkJwt');
Route::post('/reserva/reasignar','ReservaController@reasignar')->middleware('cors');//->middleware('checkJwt');
Route::get('/reserva/ver_registros','ReservaController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::post('/reserva/ingresar_promocion','ReservaController@ingresarPromocion')->middleware('cors');//->middleware('checkJwt');

/** DETALLE RESERVA **/
Route::get('/detalle_reserva/ver_registros','DetalleReservaController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::post('/detalle_reserva/modificar','DetalleReservaController@modificar')->middleware('cors');//->middleware('checkJwt');
Route::post('/detalle_reserva/eliminar','DetalleReservaController@eliminar')->middleware('cors');//->middleware('checkJwt');
Route::post('/detalle_reserva/modificar_precio','DetalleReservaController@modificarPrecio')->middleware('cors');//->middleware('checkJwt');

/** RESERVA DOCUMENTOS **/
Route::get('/reserva_documento/ver_registros','ReservaDocumentoController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::post('/reserva_documento/ingresar','ReservaDocumentoController@ingresar')->middleware('cors');//->middleware('checkJwt');
Route::post('/reserva_documento/eliminar','ReservaDocumentoController@eliminar')->middleware('cors');//->middleware('checkJwt');


//USUARIO - TOKEN
Route::post('/usuario/login','UsuarioController@login')->middleware('cors');
Route::post('/usuario/login_web','UsuarioController@loginWeb')->middleware('cors');
Route::post('/usuario/login_admin','UsuarioController@loginAdmin')->middleware('cors');
Route::post('/usuario/validar_usuario','UsuarioController@validarUsuario')->middleware('cors');
Route::post('/usuario/validar_email','UsuarioController@validarEmail')->middleware('cors');
// Route::post('/usuario/recuperar_clave','UsuarioController@recuperarClave')->middleware('cors');
Route::post('/usuario/reset_pass','UsuarioController@resetClave')->middleware('cors');
Route::post('/usuario/edit_pass','UsuarioController@cambiarClave')->middleware('cors');


/* USUARIO */
Route::post('/usuario/registrar','UsuarioController@registrar')->middleware('cors');//->middleware('checkJwt');
Route::post('/usuario/modificar','UsuarioController@modificar')->middleware('cors');//->middleware('checkJwt');
Route::post('/usuario/cambiar_clave','UsuarioController@modificarClave')->middleware('cors');//->middleware('checkJwt');
Route::get('/usuario/ver_registros','UsuarioController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::get('/usuario/ver_registro','UsuarioController@verRegistro')->middleware('cors');//->middleware('checkJwt');
Route::post('/usuario/estado','UsuarioController@estado')->middleware('cors');//->middleware('checkJwt');

/* TIPO USUARIO */
Route::post('/tipo_usuario/registrar','TipoUsuarioController@registrar')->middleware('cors');//->middleware('checkJwt');
Route::post('/tipo_usuario/modificar','TipoUsuarioController@modificar')->middleware('cors');//->middleware('checkJwt');;
Route::get('/tipo_usuario/ver_registros','TipoUsuarioController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::get('/tipo_usuario/ver_registro','TipoUsuarioController@verRegistro')->middleware('cors');//->middleware('checkJwt');
Route::post('/tipo_usuario/estado','TipoUsuarioController@estado')->middleware('cors');//->middleware('checkJwt');

/* ARTICULO */
// Route::post('/articulo/registrar','ArticuloController@registrar')->middleware('cors');//->middleware('checkJwt');
// Route::post('/articulo/modificar','ArticuloController@modificar')->middleware('cors');//->middleware('checkJwt');;
// Route::get('/articulo/ver_registros','ArticuloController@verRegistros')->middleware('cors');//->middleware('checkJwt');
// Route::get('/articulo/ver_registro','ArticuloController@verRegistro')->middleware('cors');//->middleware('checkJwt');
// Route::post('/articulo/estado','ArticuloController@estado')->middleware('cors');//->middleware('checkJwt');


/** PROYECTO */
Route::post('/proyecto/ingresar','ProyectoController@ingresar')->middleware('cors');//->middleware('checkJwt');
Route::post('/proyecto/modificar','ProyectoController@modificar')->middleware('cors');//->middleware('checkJwt');;
Route::get('/proyecto/ver_registros','ProyectoController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::get('/proyecto/verRegistrosPorEmpresa','ProyectoController@verRegistrosPorEmpresa')->middleware('cors');//->middleware('checkJwt');
Route::get('/proyecto/ver_registro','ProyectoController@verRegistro')->middleware('cors');//->middleware('checkJwt');
Route::post('/proyecto/estado','ProyectoController@estado')->middleware('cors');//->middleware('checkJwt');
Route::get('/proyecto/piso_unidad','ProyectoController@pisosUnidadProyecto')->middleware('cors');//->middleware('checkJwt');
Route::get('/proyecto/proyectos_sincro','ProyectoController@proyectosSincro')->middleware('cors');//->middleware('checkJwt');
Route::get('/proyecto/proyectos_sincro_mobysuite','ProyectoController@proyectosSincroMobysuite')->middleware('cors');//->middleware('checkJwt');
Route::get('/proyecto/proyectos_sincro_personalizado','ProyectoController@proyectosSincroPersonalizado')->middleware('cors');//->middleware('checkJwt');
Route::post('/proyecto/eliminar','ProyectoController@eliminar')->middleware('cors');//->middleware('checkJwt');
Route::get('/proyecto/proyectos_broker','ProyectoController@proyectosBroker')->middleware('cors');//->middleware('checkJwt');



/** DAHSBOAR PROMESAS ACTIVAS */
Route::get('/promesas_activas/poryecto_estaditica','PromesasActivasController@proyectoEstadisticaPromesas')->middleware('cors');//->middleware('checkJwt');
Route::get('/promesas_activas/consolidado','PromesasActivasController@consolidadoEstadisticaPromesas')->middleware('cors');//->middleware('checkJwt');


/** ESTADO UNIDAD */
Route::post('/estado_unidad/registrar','EstadoUnidadController@registrar')->middleware('cors');//->middleware('checkJwt');
Route::post('/estado_unidad/modificar','EstadoUnidadController@modificar')->middleware('cors');//->middleware('checkJwt');;
Route::get('/estado_unidad/ver_registros','EstadoUnidadController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::get('/estado_unidad/ver_registro','EstadoUnidadController@verRegistro')->middleware('cors');//->middleware('checkJwt');
Route::post('/estado_unidad/estado','EstadoUnidadController@estado')->middleware('cors');//->middleware('checkJwt');

/** PROYECTO DATOS */
Route::post('/proyecto_datos/registrar','ProyectoDatosController@registrar')->middleware('cors');//->middleware('checkJwt');
Route::post('/proyecto_datos/modificar','ProyectoDatosController@modificar')->middleware('cors');//->middleware('checkJwt');;
Route::get('/proyecto_datos/ver_registros','ProyectoDatosController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::get('/proyecto_datos/ver_registro','ProyectoDatosController@verRegistro')->middleware('cors');//->middleware('checkJwt');
Route::post('/proyecto_datos/estado','ProyectoDatosController@estado')->middleware('cors');//->middleware('checkJwt');

/** EMPRESA */
Route::post('/empresa/registrar','EmpresaController@registrar')->middleware('cors');//->middleware('checkJwt');
Route::post('/empresa/modificar','EmpresaController@modificar')->middleware('cors');//->middleware('checkJwt');;
Route::get('/empresa/ver_registros','EmpresaController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::get('/empresa/ver_registro','EmpresaController@verRegistro')->middleware('cors');//->middleware('checkJwt');
Route::post('/empresa/estado','EmpresaController@estado')->middleware('cors');//->middleware('checkJwt');
Route::get('/empresa/empresas_broker','EmpresaController@empresasBroker')->middleware('cors');//->middleware('checkJwt');

/** SINCRO */
Route::get('/sincro/unidades_urmeneta','SincroController@sincroUnidadesUrmeneta')->middleware('cors');//->middleware('checkJwt');
Route::get('/sincro/unidades_stitchkin','SincroController@sincroUnidadesStitchkin')->middleware('cors');//->middleware('checkJwt');
Route::get('/sincro/unidades_neoflorida','SincroController@sincroUnidadesNeoflorida')->middleware('cors');//->middleware('checkJwt');
Route::get('/sincro/unidades_mobysuite','SincroController@sincroUnidadesMobysuite')->middleware('cors');//->middleware('checkJwt');
Route::get('/sincro/unidades_limit','SincroController@sincroUnidadesLimit')->middleware('cors');//->middleware('checkJwt');

Route::get('/sincro/desestimientos_santolaya','SincroController@sincroDesestimientosSantolaya')->middleware('cors');//->middleware('checkJwt');
Route::get('/sincro/desestimientos_deisa','SincroController@sincroDesestimientosDeisa')->middleware('cors');//->middleware('checkJwt');
Route::get('/sincro/sincro_24d_santolaya','SincroController@sincro24dSantolaya')->middleware('cors');//->middleware('checkJwt');
Route::get('/sincro/sincro_24d_deisa','SincroController@sincro24dDeisa')->middleware('cors');//->middleware('checkJwt');

Route::get('/sincro/encriptar_pass','SincroController@encriptar_pass')->middleware('cors');
Route::get('/sincro/decriptar_pass','SincroController@encriptar_pass')->middleware('cors');

/** SINCRO DHUNTER */
Route::post('/sincro/unidades_dhunter','SincroController@sincroUnidadesDhunter')->middleware('cors');//->middleware('checkJwt');

/* TEST */
Route::get('/sincro/test','Test@sincroTest')->middleware('cors');

/** PROYECTO METAS */
Route::post('/proyecto_meta/registrar','ProyectoMetaController@registrar')->middleware('cors');//->middleware('checkJwt');
Route::post('/proyecto_meta/modificar','ProyectoMetaController@modificar')->middleware('cors');//->middleware('checkJwt');;
Route::post('/proyecto_meta/ingresar_modificar','ProyectoMetaController@ingresarModificar')->middleware('cors');//->middleware('checkJwt');;
Route::get('/proyecto_meta/ver_registros','ProyectoMetaController@verRegistros')->middleware('cors');//->middleware('checkJwt');
Route::get('/proyecto_meta/ver_registro','ProyectoMetaController@verRegistro')->middleware('cors');//->middleware('checkJwt');
Route::post('/proyecto_meta/estado','ProyectoMetaController@estado')->middleware('cors');//->middleware('checkJwt');

/* UNIDAD ASIGNADA */
Route::post('/unidad_asignada/asignar_broker','UnidadAsignadaController@asignarBroker')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad_asignada/eliminar','UnidadAsignadaController@eliminarAsignarBroker')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad_asignada/eliminar_masivo','UnidadAsignadaController@eliminarAsignarMasivo')->middleware('cors');//->middleware('checkJwt');
Route::post('/unidad_asignada/ver_asignaciones_desasignacion','UnidadAsignadaController@verAsignacionesDesasignacion')->middleware('cors');

/* EXPORTAR BROKER EXCEL */
Route::get('/unidad/broker_unidades/{id_proyecto}', 'UnidadController@reporteBrokerUnidades')->middleware('cors'); //->middleware('checkJwt');
Route::get('/unidad/reporteBrokerPrecioUnidades/{id_proyecto}', 'UnidadController@reporteBrokerPrecioUnidades')->middleware('cors'); //->middleware('checkJwt');

/* ARCHIVO */
Route::post('/archivo/registrar','ArchivoController@registrar')->middleware('cors');//->middleware('checkJwt');
Route::post('/archivo/procesar_archivo','ArchivoController@procesarArchivo')->middleware('cors');//->middleware('checkJwt');


/*
|--------------------------------------------------------
| RUTAS INTEGRACIÓN DHUB API EXTERNA
|--------------------------------------------------------
*/
Route::group(['prefix' => 'integracion', 'middleware' => ['cors','checkApiKey']], function () {
    // Ajustar precio
    Route::post('/ajustar-precio', 'IntegracionController@ajustarPrecio');
    // Asignar broker
    Route::any('/asignar-broker', 'IntegracionController@asignarBroker');
    // Estado general de unidad
    Route::any('/estado', 'IntegracionController@estado');
    // Bloqueo de sincronización
    Route::post('/estado-bloq', 'IntegracionController@estadoBloq');
    // Estado lógico de unidad
    Route::post('/estado-unidad', 'IntegracionController@estadoUnidad');
});
