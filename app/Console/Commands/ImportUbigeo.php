<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Department;
use App\Models\Province;
use App\Models\District;

class ImportUbigeo extends Command
{
    protected $signature = 'ubigeo:import {file : Ruta del CSV (dept,prov,dist)} {--truncate : Limpia tablas antes de importar}';
    protected $description = 'Importa departamentos, provincias y distritos desde un CSV (Perú)';

    public function handle(): int
    {
        $file = $this->argument('file');
        if (!is_file($file)) {
            $this->error("Archivo no encontrado: $file");
            return self::FAILURE;
        }

        if ($this->option('truncate')) {
            $driver = DB::getDriverName();
            if ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = OFF');
            } else {
                \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
            }
            District::query()->delete();
            Province::query()->delete();
            Department::query()->delete();
            if ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = ON');
            } else {
                \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
            }
        }

        $this->info('Leyendo CSV...');
        $h = fopen($file, 'r');
        if (!$h) { $this->error('No se pudo abrir el archivo'); return self::FAILURE; }

        $header = null; $rows = 0; $insertedD=0; $insertedP=0; $insertedDi=0;
        $deptCache = []; // nombre => id
        $provCache = []; // deptId|nombre => id

        while (($data = fgetcsv($h)) !== false) {
            if ($header === null) {
                $header = array_map(fn($v) => strtolower(trim($v)), $data);
                continue;
            }
            $rows++;
            $row = [];
            foreach ($header as $i => $key) {
                $row[$key] = $data[$i] ?? '';
            }

            $dName = trim($row['department_name'] ?? $row['departamento'] ?? '');
            $pName = trim($row['province_name'] ?? $row['provincia'] ?? '');
            $diName = trim($row['district_name'] ?? $row['distrito'] ?? '');
            if ($dName === '' || $pName === '' || $diName === '') continue;

            // Department
            $dKey = mb_strtoupper($dName);
            if (!isset($deptCache[$dKey])) {
                $dept = Department::firstOrCreate(['nombre' => $dName]);
                $deptCache[$dKey] = $dept->id; $insertedD++;
            }
            $deptId = $deptCache[$dKey];

            // Province
            $pKey = $deptId.'|'.mb_strtoupper($pName);
            if (!isset($provCache[$pKey])) {
                $prov = Province::firstOrCreate(['department_id' => $deptId, 'nombre' => $pName]);
                $provCache[$pKey] = $prov->id; $insertedP++;
            }
            $provId = $provCache[$pKey];

            // District
            $existsDi = District::where('province_id', $provId)->where('nombre', $diName)->exists();
            if (!$existsDi) { District::create(['province_id' => $provId, 'nombre' => $diName]); $insertedDi++; }
        }
        fclose($h);

        $this->info("Filas leídas: $rows");
        $this->info("Departamentos creados/validados: $insertedD");
        $this->info("Provincias creadas/validadas: $insertedP");
        $this->info("Distritos creados: $insertedDi");
        return self::SUCCESS;
    }
}
