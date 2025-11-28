<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use App\Services\RiskScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RiskPredictionController extends Controller
{
    public function __construct(private RiskScoringService $scoring) {}

    public function predictBySolicitud(Solicitud $solicitud)
    {
        try {
            $result = $this->scoring->scoreSolicitud($solicitud);

            $solicitud->fill([
                'riesgo_score' => $result['score'] ?? null,
                'riesgo_label' => $result['label'] ?? null,
                'riesgo_version' => $result['version'] ?? null,
                'riesgo_explicacion' => $result['explicacion'] ?? null,
                'riesgo_predicho_en' => now(),
            ])->save();

            return response()->json([
                'ok' => true,
                'id' => $solicitud->id,
                'score' => $solicitud->riesgo_score,
                'label' => $solicitud->riesgo_label,
                'version' => $solicitud->riesgo_version,
                'fuente' => $result['fuente'] ?? null,
                'explicacion' => $solicitud->riesgo_explicacion,
            ]);
        } catch (\Throwable $e) {
            Log::error('Risk scoring failed', ['error' => $e->getMessage(), 'id' => $solicitud->id]);
            return response()->json(['ok' => false, 'error' => 'Risk scoring not available'], 503);
        }
    }

    public function bulkPredict(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['ok' => false, 'error' => 'Debe proporcionar ids'], 422);
        }

        $done = [];
        $errors = [];
        foreach (Solicitud::whereIn('id', $ids)->cursor() as $solicitud) {
            try {
                $this->predictBySolicitud($solicitud);
                $done[] = $solicitud->id;
            } catch (\Throwable $e) {
                $errors[] = ['id' => $solicitud->id, 'error' => $e->getMessage()];
            }
        }

        return response()->json(['ok' => true, 'procesados' => $done, 'errores' => $errors]);
    }
}
