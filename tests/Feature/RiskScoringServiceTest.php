<?php

namespace Tests\Feature;

use App\Models\Solicitud;
use App\Services\RiskScoringService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RiskScoringServiceTest extends TestCase
{
    private function sampleSolicitud(): Solicitud
    {
        return new Solicitud([
            'tipo' => 'Nuevo',
            'fecha' => now(),
            'modalidad' => 'Clasico',
            'titular' => ['ingreso' => 2000, 'sbs' => 'Normal', 'ubicacion' => 'Lima'],
            'prestamo' => ['importe' => 5000, 'plazo' => 12, 'tasa' => 10, 'periodo' => 'Mensual'],
            'fiador' => null,
        ]);
    }

    public function test_returns_placeholder_when_service_fails(): void
    {
        Config::set('risk.api_url', 'http://fake');
        Config::set('risk.predict_endpoint', '/predict');
        Http::fake([
            '*' => Http::response([], 500),
        ]);

        $svc = new RiskScoringService();
        $res = $svc->scoreSolicitud($this->sampleSolicitud());

        $this->assertEquals('placeholder', $res['fuente']);
        $this->assertEquals('v0-placeholder', $res['version']);
        $this->assertArrayHasKey('score', $res);
    }

    public function test_returns_model_response_when_available(): void
    {
        Config::set('risk.api_url', 'http://fake');
        Config::set('risk.predict_endpoint', '/predict');
        Http::fake([
            '*' => Http::response([
                'score' => 0.75,
                'label' => 'Alto',
                'version' => 'v1-local',
                'fuente' => 'modelo',
                'explicacion' => ['top_features' => []],
            ], 200),
        ]);

        $svc = new RiskScoringService();
        $res = $svc->scoreSolicitud($this->sampleSolicitud());

        $this->assertEquals(0.75, $res['score']);
        $this->assertEquals('modelo', $res['fuente']);
        $this->assertEquals('v1-local', $res['version']);
    }
}
