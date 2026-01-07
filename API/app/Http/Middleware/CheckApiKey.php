<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckApiKey
{
    /**
     * Manejar una solicitud entrante.
     * Valida la API Key enviada por GET o POST, con reglas:
     * - Debe existir el parámetro 'apikey'.
     * - Debe existir en la tabla 'clave_api'.
     * - Debe estar activa (estado=1).
     * - Si tiene fecha_expiracion, no debe estar vencida.
     * - Si tiene ip_permitida, debe coincidir con la IP de la solicitud.
     * Registra logs para auditoría.
     */
    public function handle($request, Closure $next)
    {
        $apikey = $request->input('apikey') ?: $request->query('apikey');
        $clientIp = $request->ip();

        Log::info('[CheckApiKey] Inicio validación', ['apikey' => $apikey, 'ip' => $clientIp, 'url' => $request->fullUrl()]);

        if (empty($apikey)) {
            Log::warning('[CheckApiKey] Falta apikey en la solicitud');
            return response(['estado' => 0, 'msg' => 'apikey requerida', 'request' => $request->all()], 401)
                ->header('Content-Type', 'application/json');
        }

        $registro = DB::table('clave_api')->where('clave', $apikey)->first();
        if (!$registro) {
            Log::warning('[CheckApiKey] apikey no encontrada');
            return response(['estado' => 0, 'msg' => 'apikey inválida', 'request' => $request->all()], 401)
                ->header('Content-Type', 'application/json');
        }

        if ((int) $registro->estado !== 1) {
            Log::warning('[CheckApiKey] apikey inactiva', ['estado' => $registro->estado]);
            return response(['estado' => 0, 'msg' => 'apikey inactiva', 'request' => $request->all()], 403)
                ->header('Content-Type', 'application/json');
        }

        if (!empty($registro->fecha_expiracion)) {
            $exp = strtotime($registro->fecha_expiracion);
            if ($exp !== false && $exp < time()) {
                Log::warning('[CheckApiKey] apikey expirada', ['fecha_expiracion' => $registro->fecha_expiracion]);
                return response(['estado' => 0, 'msg' => 'apikey expirada', 'request' => $request->all()], 403)
                    ->header('Content-Type', 'application/json');
            }
        }

        // Validación de IP permitida (admite comodín "*" y múltiples IP separadas por comas)
        $ipPermitida = trim((string) ($registro->ip_permitida ?? ''));
        if ($ipPermitida !== '') {
            $listaIps = array_filter(array_map('trim', explode(',', $ipPermitida)), function ($ip) {
                return $ip !== '';
            });
            $permiteCualquiera = in_array('*', $listaIps, true);

            if (!$permiteCualquiera) {
                if (!in_array($clientIp, $listaIps, true)) {
                    Log::warning('[CheckApiKey] IP no permitida', ['ip_permitida' => $registro->ip_permitida, 'ip_cliente' => $clientIp, 'lista_ips' => $listaIps]);
                    return response(['estado' => 0, 'msg' => 'ip no permitida', 'request' => $request->all()], 403)
                        ->header('Content-Type', 'application/json');
                }
            }
        }

        Log::info('[CheckApiKey] Validación exitosa');
        return $next($request);
    }
}