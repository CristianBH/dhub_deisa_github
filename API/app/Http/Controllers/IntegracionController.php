<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Unidad;

class IntegracionController extends Controller
{
    /**
     * Ajustar precio de unidades por filtros
     *
     * Validar y aplicar ajustes de precio a las unidades filtradas por proyecto, tipología, tipo de precio y orientación.
     * Parámetros esperados (POST):
     * - id_proyecto (number, requerido)
     * - cantidad (number, requerido)
     * - tipo_precio (string, opcional) => se usa en filtro 'tipo'
     * - tipologia (string, opcional)
     * - orientacion (string, opcional)
     * - categoria_precios (number, requerido: 1=precio_uf, 2=precio_broker, 3=precio_lista)
     * - radio_accion (number, requerido: 1=aumentar, 2=disminuir)
     * - radio_modalidad (number, requerido: 1=porcentaje, 2=cantidad fija)
     */
    public function ajustarPrecio(Request $request)
    {
        $datos = [];
        $error = [];
        $filtro = [];
        $campos_requeridos = 0;

        Log::info('IntegracionController@ajustarPrecio - inicio', ['request' => $request->all()]);

        if (empty($request->id_proyecto) || (int)$request->id_proyecto == 0) {
            $error['id_proyecto'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if (empty($request->cantidad) || trim($request->cantidad) == '') {
            $error['cantidad'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if ($campos_requeridos == 0) {
            if (!empty($request->id_proyecto))
                $filtro[] = ['id_proyecto', $request->id_proyecto];
            if (!empty($request->tipo_precio))
                $filtro[] = ['tipo', $request->tipo_precio];
            if (!empty($request->tipologia))
                $filtro[] = ['tipologia', $request->tipologia];
            if (!empty($request->orientacion))
                $filtro[] = ['orientacion', $request->orientacion];

            $cant_reg = Unidad::where($filtro)->count();

            if ($cant_reg > 0) {
                $datos['estado'] = 1;
                $datos['cantidad_registros'] = $cant_reg;
                $datos['request'] = $request->all();

                $registros = Unidad::where($filtro)->get();
                foreach ($registros as $value) {
                    $registro = Unidad::find($value->id);

                    switch ((int)$request->categoria_precios) {
                        case 1: // precio_uf
                            if ($request->radio_accion == '1') { // aumentar
                                if ($request->radio_modalidad == '1') { // porcentaje
                                    $registro->precio_uf = $registro->precio_uf + ($registro->precio_uf * ($request->cantidad / 100));
                                } else {
                                    $registro->precio_uf = $registro->precio_uf + $request->cantidad;
                                }
                            } else { // disminuir
                                if ($request->radio_modalidad == '1') { // porcentaje
                                    $registro->precio_uf = $registro->precio_uf - ($registro->precio_uf * ($request->cantidad / 100));
                                } else {
                                    $registro->precio_uf = $registro->precio_uf - $request->cantidad;
                                }
                            }
                            break;
                        case 2: // precio_broker
                            if ($request->radio_accion == '1') { // aumentar
                                if ($request->radio_modalidad == '1') { // porcentaje
                                    $registro->precio_broker = $registro->precio_broker + ($registro->precio_broker * ($request->cantidad / 100));
                                } else {
                                    $registro->precio_broker = $registro->precio_broker + $request->cantidad;
                                }
                            } else { // disminuir
                                if ($request->radio_modalidad == '1') { // porcentaje
                                    $registro->precio_broker = $registro->precio_broker - ($registro->precio_broker * ($request->cantidad / 100));
                                } else {
                                    $registro->precio_broker = $registro->precio_broker - $request->cantidad;
                                }
                            }
                            break;
                        case 3: // precio_lista
                            if ($request->radio_accion == '1') { // aumentar
                                if ($request->radio_modalidad == '1') { // porcentaje
                                    $registro->precio_lista = $registro->precio_lista + ($registro->precio_lista * ($request->cantidad / 100));
                                } else {
                                    $registro->precio_lista = $registro->precio_lista + $request->cantidad;
                                }
                            } else { // disminuir
                                if ($request->radio_modalidad == '1') { // porcentaje
                                    $registro->precio_lista = $registro->precio_lista - ($registro->precio_lista * ($request->cantidad / 100));
                                } else {
                                    $registro->precio_lista = $registro->precio_lista - $request->cantidad;
                                }
                            }
                            break;
                        default:
                            // categoría no válida
                            Log::warning('IntegracionController@ajustarPrecio - categoria_precios inválida', ['categoria_precios' => $request->categoria_precios]);
                            continue 2;
                    }

                    $registro->save();
                }

                Log::info('IntegracionController@ajustarPrecio - éxito', ['actualizados' => $cant_reg]);
            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Sin registros';
                $datos['request'] = $request->all();
                Log::info('IntegracionController@ajustarPrecio - sin registros', ['filtro' => $filtro]);
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
            Log::warning('IntegracionController@ajustarPrecio - validación fallida', ['error' => $error]);
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    /**
     * Asignar broker a una o varias unidades
     *
     * Parámetros esperados (POST):
     * - id_broker (number, opcional)
     * - unidades[] (array, requerido)
     */
    public function asignarBroker(Request $request)
    {
        $datos = [];
        $error = [];
        $campos_requeridos = 0;

        Log::info('IntegracionController@asignarBroker - inicio', ['request' => $request->all()]);

        if ($request->unidades == null) {
            $error['unidades'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if ($campos_requeridos == 0) {
            for ($i = 0; $i < count($request->unidades); $i++) {
                $filtros = [];
                $filtros[] = ['id', $request->unidades[$i]];
                $cant_reg = Unidad::where($filtros)->count();
                if ($cant_reg > 0) {
                    $unidad = Unidad::find($request->unidades[$i]);
                    $unidad->id_usuario = $request->id_broker;
                    $unidad->save();
                }
            }

            $datos['estado'] = 1;
            $datos['msg'] = 'Registro Actualizado';
            $datos['request'] = $request->all();
            Log::info('IntegracionController@asignarBroker - éxito', ['total_unidades' => count($request->unidades)]);
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
            Log::warning('IntegracionController@asignarBroker - validación fallida', ['error' => $error]);
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    /**
     * Cambiar estado (activo/inactivo) de una unidad
     *
     * Parámetros esperados (POST):
     * - id (number, requerido)
     * - estado (number, requerido)
     */
    public function estado(Request $request)
    {
        $datos = [];
        $error = [];
        $campos_requeridos = 0;

        Log::info('IntegracionController@estado - inicio', ['request' => $request->all()]);

        if (empty($request->id) || (int)$request->id == 0) {
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if ($request->estado === null || $request->estado === '') {
            $error['estado'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        // Validación numérica (coherente con UnidadController)
        if ($campos_requeridos == 0 && !is_numeric($request->estado)) {
            $error['estado'] = 'Debe ser numérico';
            $campos_requeridos = 1;
        }

        if ($campos_requeridos == 0) {
            $filtros[] = ['id', $request->id];
            $cant_reg = Unidad::where($filtros)->count();
            if ($cant_reg > 0) {
                $unidad = Unidad::find($request->id);
                $unidad->estado = (int)$request->estado;
                if ($unidad->save()) {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Actualizado';
                    $datos['request'] = $request->all();
                    Log::info('IntegracionController@estado - éxito', ['id' => $request->id, 'estado' => (int)$request->estado]);
                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al actualizar el registro';
                    $datos['request'] = $request->all();
                    Log::error('IntegracionController@estado - error al guardar', ['id' => $request->id]);
                }
            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existe';
                $datos['request'] = $request->all();
                Log::warning('IntegracionController@estado - unidad no encontrada', ['id' => $request->id]);
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
            Log::warning('IntegracionController@estado - validación fallida', ['error' => $error]);
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    /**
     * Bloqueo/Desbloqueo de sincronización de una unidad
     *
     * Parámetros esperados (POST):
     * - id (number, requerido)
     * - estado (number, requerido: 1 bloquear, 0 desbloquear)
     */
    public function estadoBloq(Request $request)
    {
        $datos = [];
        $error = [];
        $campos_requeridos = 0;

        Log::info('IntegracionController@estadoBloq - inicio', ['request' => $request->all()]);

        if (empty($request->id) || (int)$request->id == 0) {
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if ($request->estado === null) {
            $error['estado'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if ($campos_requeridos == 0) {
            $filtros[] = ['id', $request->id];
            $cant_reg = Unidad::where($filtros)->count();
            if ($cant_reg > 0) {
                $unidad = Unidad::find($request->id);
                $unidad->bloqueo_sincro = (int)$request->estado;
                if ($unidad->save()) {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Actualizado';
                    $datos['request'] = $request->all();
                    Log::info('IntegracionController@estadoBloq - éxito', ['id' => $request->id, 'estado' => (int)$request->estado]);
                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al actualizar el registro';
                    $datos['request'] = $request->all();
                    Log::error('IntegracionController@estadoBloq - error al guardar', ['id' => $request->id]);
                }
            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existe';
                $datos['request'] = $request->all();
                Log::warning('IntegracionController@estadoBloq - unidad no encontrada', ['id' => $request->id]);
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
            Log::warning('IntegracionController@estadoBloq - validación fallida', ['error' => $error]);
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    /**
     * Cambiar estado interno/lógico de una unidad
     *
     * Parámetros esperados (POST):
     * - id (number, requerido)
     * - estado_unidad (string, requerido)
     */
    public function estadoUnidad(Request $request)
    {
        $datos = [];
        $error = [];
        $campos_requeridos = 0;

        Log::info('IntegracionController@estadoUnidad - inicio', ['request' => $request->all()]);

        if (empty($request->id) || (int)$request->id == 0) {
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if ($request->estado_unidad === null) {
            $error['estado_unidad'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if ($campos_requeridos == 0) {
            $filtros[] = ['id', $request->id];
            $cant_reg = Unidad::where($filtros)->count();
            if ($cant_reg > 0) {
                $unidad = Unidad::find($request->id);
                $unidad->estado_unidad = $request->estado_unidad;
                if ($unidad->save()) {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Actualizado';
                    $datos['request'] = $request->all();
                    Log::info('IntegracionController@estadoUnidad - éxito', ['id' => $request->id, 'estado_unidad' => $request->estado_unidad]);
                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al actualizar el registro';
                    $datos['request'] = $request->all();
                    Log::error('IntegracionController@estadoUnidad - error al guardar', ['id' => $request->id]);
                }
            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existe';
                $datos['request'] = $request->all();
                Log::warning('IntegracionController@estadoUnidad - unidad no encontrada', ['id' => $request->id]);
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
            Log::warning('IntegracionController@estadoUnidad - validación fallida', ['error' => $error]);
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
}