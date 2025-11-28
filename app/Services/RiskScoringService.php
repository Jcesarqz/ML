<?php

namespace App\Services;

use App\Models\Solicitud;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RiskScoringService
{
    /**
     * Llama al servicio ML y devuelve la estructura estándar.
     */
    public function scoreSolicitud(Solicitud $solicitud): array
    {
        // Construir payload de features desde la solicitud
        $monto = (float) data_get($solicitud->prestamo, 'importe', 0);
        $plazo = (int) data_get($solicitud->prestamo, 'plazo', 0);
        $ingreso = (float) data_get($solicitud->titular, 'ingreso', 0);
        $tasa = (float) data_get($solicitud->prestamo, 'tasa', 0);
        $periodoPago = (string) data_get($solicitud->prestamo, 'periodo', 'Mensual');
        $gracia = (int) data_get($solicitud->prestamo, 'gracia', 0);
        $cuota = (float) data_get($solicitud->prestamo, 'cuota', 0);
        $total = (float) data_get($solicitud->prestamo, 'total', 0);
        $dti = 0.0;
        if ($ingreso > 0 && $plazo > 0) {
            $cuotaCalc = ($monto + ($monto * ($tasa / 100))) / max(1, $plazo);
            $cuota = $cuota > 0 ? $cuota : $cuotaCalc;
            $dti = $cuota / $ingreso;
        }

        $payload = [
            'features' => [
                'monto' => $monto,
                'plazo' => $plazo,
                'ingreso' => $ingreso,
                'dti' => $dti,
                'tasa' => $tasa,
                'cuota' => $cuota,
                'total' => $total,
                'periodo_pago' => $periodoPago,
                'gracia' => $gracia,
                'sbs' => (string) data_get($solicitud->titular, 'sbs'),
                'estado_sbs' => (string) data_get($solicitud->titular, 'sbs_estado'),
                'conyuge' => (string) data_get($solicitud->titular, 'conyuge'),
                'ubicacion' => (string) data_get($solicitud->titular, 'ubicacion'),
            ],
        ];

        // Intentar llamada HTTP al servicio ML (contrato anidado primero, luego plano)
        try {
            $base = rtrim(config('risk.api_url'), '/');
            $endpoint = config('risk.predict_endpoint');
            if ($base) {
                // 1) Contrato anidado { features: {...} }
                $resp = Http::timeout((int) config('risk.timeout', 5))
                    ->acceptJson()
                    ->post($base . $endpoint, $payload)
                    ->throw()
                    ->json();
                $score = $resp['score'] ?? null;
                $label = $resp['label'] ?? null;
                $version = $resp['version'] ?? null;
                $expli = $resp['explicacion'] ?? null;
                if ($score !== null || $label !== null) {
                    if (($resp['fuente'] ?? '') === 'placeholder') {
                        Log::warning('Risk scoring respondió placeholder', ['id' => $solicitud->id, 'version' => $version]);
                    }
                    return [
                        'score' => $score,
                        'label' => $label,
                        'version' => $version,
                        'explicacion' => $expli,
                        'fuente' => $resp['fuente'] ?? null,
                    ];
                }

                // 2) Fallback contrato plano { edad, ingreso_mensual, ... }
                $flat = [
                    'edad' => (int) data_get($solicitud->titular, 'edad', 35),
                    'ingreso_mensual' => $ingreso,
                    'historial_mora' => (int) data_get($solicitud->titular, 'historial_mora', 0),
                    'relacion_deuda_ingreso' => $dti,
                    'monto_solicitado' => $monto,
                    'plazo_meses' => $plazo,
                    'cantidad_creditos_previos' => (int) data_get($solicitud->titular, 'creditos_previos', 1),
                    'tipo_empleo' => (string) data_get($solicitud->titular, 'tipo_empleo', 'Dependiente'),
                ];
                $resp2 = Http::timeout((int) config('risk.timeout', 5))
                    ->acceptJson()
                    ->post($base . $endpoint, $flat)
                    ->throw()
                    ->json();

                // Mapear claves alternativas { probabilidad, riesgo }
                $score2 = $resp2['score'] ?? ($resp2['probabilidad'] ?? null);
                $label2 = $resp2['label'] ?? ($resp2['riesgo'] ?? null);
                $version2 = $resp2['version'] ?? null;
                $expli2 = $resp2['explicacion'] ?? null;
                if ($score2 !== null || $label2 !== null) {
                    if (($resp2['fuente'] ?? '') === 'placeholder') {
                        Log::warning('Risk scoring fallback respondió placeholder', ['id' => $solicitud->id, 'version' => $version2]);
                    }
                    return [
                        'score' => is_numeric($score2) ? (float) $score2 : null,
                        'label' => $label2,
                        'version' => $version2,
                        'explicacion' => $expli2,
                        'fuente' => $resp2['fuente'] ?? null,
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::error('Risk scoring request failed', ['id' => $solicitud->id, 'error' => $e->getMessage()]);
        }

        // Placeholder si no hay servicio o falla la llamada
        $placeholderScore = max(0.0, min(1.0, 0.1 + 0.8 * $dti));
        $placeholderLabel = $placeholderScore >= 0.5 ? 'Alto' : 'Bajo';
        return [
            'score' => $placeholderScore,
            'label' => $placeholderLabel,
            'version' => 'v0-placeholder',
            'explicacion' => [
                'top_features' => [
                    ['feature' => 'dti', 'impacto' => round(0.8 * $dti, 3)],
                    ['feature' => 'plazo', 'impacto' => round($plazo * 0.005, 3)],
                ],
            ],
            'fuente' => 'placeholder',
        ];
    }
}
