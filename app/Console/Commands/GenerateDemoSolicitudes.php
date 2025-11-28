<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Solicitud;

class GenerateDemoSolicitudes extends Command
{
    protected $signature = 'demo:solicitudes {--n=50 : Cantidad de registros a crear}';
    protected $description = 'Genera solicitudes de préstamo sintéticas para pruebas (demo)';

    public function handle(): int
    {
        $n = (int) $this->option('n');
        if ($n <= 0) { $this->error('La cantidad debe ser > 0'); return self::FAILURE; }

        $faker = \Faker\Factory::create('es_PE');

        $tipos = ['Nuevo','Renovacion'];
        $modalidades = ['Clasico','Convenio','PM Compra de Deuda','Otro'];
        $periodos = ['Mensual','Quincenal','Semanal'];

        $count = 0;
        for ($i=0; $i<$n; $i++) {
            $tipo = $faker->randomElement($tipos);
            $modalidad = $faker->randomElement($modalidades);
            $fecha = $faker->dateTimeBetween('-60 days', 'now')->format('Y-m-d');

            $ingreso = max(800, (int) round($faker->randomFloat(2, 800, 6000)));
            $importe = max(800, (int) round($faker->randomFloat(2, $ingreso*0.3, $ingreso*2)));
            $plazo = $faker->randomElement([6,8,10,12,15,18]);
            $periodo = $faker->randomElement($periodos);
            $tasa = $faker->randomFloat(2, 1.0, 3.0); // tasa directa % aprox.
            $gracia = $faker->randomElement([0,0,0,1]);

            $cuota_protegida = $faker->boolean(20);
            $seg_des = $faker->randomFloat(2, 0, 2.5);
            $seg_cuota = $cuota_protegida ? $faker->randomFloat(2, 0.5, 5.0) : 0.0;

            $titular = [
                'nombre' => $faker->name(),
                'dni' => str_pad((string) $faker->numberBetween(0, 99999999), 8, '0', STR_PAD_LEFT),
                'ruc' => null,
                'sbs' => $faker->randomElement(['Normal','CPP','Deficiente','Dudoso','Prdida']),
                'conyuge' => $faker->boolean(30) ? $faker->name() : null,
                'pareja' => $faker->boolean(30) ? 'Con pareja' : 'Sin pareja',
                'telefono1' => $faker->numerify('9########'),
                'telefono2' => $faker->boolean(40) ? $faker->numerify('9########') : null,
                'email' => $faker->safeEmail(),
                'direccion' => $faker->streetAddress(),
                'distrito' => null, 'provincia' => null, 'departamento' => null,
                'referencia' => $faker->sentence(3),
                'ingreso' => $ingreso,
            ];

            $prestamo = [
                'importe' => $importe,
                'periodo' => $periodo,
                'plazo' => $plazo,
                'gracia' => $gracia,
                'tasa' => $tasa,
                'cuota' => round(($importe + ($importe * ($tasa/100))) / max(1,$plazo), 2),
                'total' => round($importe + ($importe * ($tasa/100)), 2),
                'moneda' => 'PEN',
                'inicio' => $fecha,
                'ultima' => $fecha,
                'cuota_protegida' => $cuota_protegida,
                'seg_desgravamen' => $seg_des,
                'seg_cuota' => $seg_cuota,
                'tea' => null,
                'tcea' => null,
            ];

            $fiador = [
                'nombre' => $faker->boolean(50) ? $faker->name() : null,
                'renovacion' => $faker->boolean(30) ? 'SI' : 'NO',
                'nro_prestamo' => $faker->boolean(30) ? (string) $faker->numberBetween(10000,99999) : null,
                'deuda_anterior' => $faker->boolean(30) ? $faker->randomFloat(2, 0, 5000) : null,
                'monto_neto' => $faker->boolean(50) ? $faker->randomFloat(2, 0, 6000) : null,
            ];

            Solicitud::create([
                'tipo' => $tipo,
                'fecha' => $fecha,
                'modalidad' => $modalidad,
                'titular' => $titular,
                'prestamo' => $prestamo,
                'fiador' => $fiador,
                'estado' => 'Pendiente',
            ]);
            $count++;
        }

        $this->info("Solicitudes creadas: {$count}");
        $this->info('Visita /solicitud/lista para ver los registros');
        return self::SUCCESS;
    }
}

