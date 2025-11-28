<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Client;

class GenerateDemoClients extends Command
{
    protected $signature = 'demo:clients {--n=200 : Cantidad de clientes a generar} {--tipo=Cliente : Tipo (Cliente o Proveedor)}';
    protected $description = 'Genera clientes/proveedores sintéticos para demo';

    public function handle(): int
    {
        $n = (int) $this->option('n');
        $tipo = (string) $this->option('tipo');
        if ($n <= 0) { $this->error('La cantidad debe ser > 0'); return self::FAILURE; }

        $faker = \Faker\Factory::create('es_PE');
        $sbsOpts = ['Normal','CPP','Deficiente','Dudoso','Pérdida'];
        $sexos = ['Varón','Mujer','Otro',''];

        $count = 0;
        for ($i=0; $i<$n; $i++) {
            Client::create([
                'tipo' => $tipo,
                'nombre' => $faker->firstName(),
                'apellido' => $faker->lastName(),
                'dni' => str_pad((string) $faker->numberBetween(0, 99999999), 8, '0', STR_PAD_LEFT),
                'ruc' => $faker->boolean(20) ? (string) $faker->numberBetween(10000000000, 10999999999) : null,
                'telefono1' => $faker->numerify('9########'),
                'telefono2' => $faker->boolean(40) ? $faker->numerify('9########') : null,
                'email' => $faker->safeEmail(),
                'sbs' => $faker->randomElement($sbsOpts),
                'sexo' => $faker->randomElement($sexos),
                'departamento' => null,
                'provincia' => null,
                'distrito' => null,
                'conyuge' => $faker->boolean(30) ? $faker->name() : null,
                'direccion' => $faker->streetAddress(),
                'referencia' => $faker->sentence(3),
                // Lima aprox
                'ubicacion' => ($faker->randomFloat(6, -12.20, -11.80)) . ',' . ($faker->randomFloat(6, -77.20, -76.80)),
                'estado' => $faker->randomElement(['Activo','Activo','Activo','Inactivo']),
            ]);
            $count++;
        }

        $this->info("Clientes generados: {$count} ({$tipo})");
        $this->info('Abra Colaboradores > Cliente - Proveedor para verlos');
        return self::SUCCESS;
    }
}

