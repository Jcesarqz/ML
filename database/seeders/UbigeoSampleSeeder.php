<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Province;
use App\Models\District;

class UbigeoSampleSeeder extends Seeder
{
    public function run(): void
    {
        // Lima
        $lima = Department::firstOrCreate(['nombre' => 'Lima']);
        $provLima = Province::firstOrCreate(['department_id' => $lima->id, 'nombre' => 'Lima']);
        foreach (['Miraflores','San Isidro','Santiago de Surco','San Borja','San Juan de Lurigancho'] as $d) {
            District::firstOrCreate(['province_id' => $provLima->id, 'nombre' => $d]);
        }
        $provHuaral = Province::firstOrCreate(['department_id' => $lima->id, 'nombre' => 'Huaral']);
        foreach (['Huaral','Aucallama','Chancay'] as $d) {
            District::firstOrCreate(['province_id' => $provHuaral->id, 'nombre' => $d]);
        }
        $provCanete = Province::firstOrCreate(['department_id' => $lima->id, 'nombre' => 'Cañete']);
        foreach (['San Vicente de Cañete','Imperial','Mala'] as $d) {
            District::firstOrCreate(['province_id' => $provCanete->id, 'nombre' => $d]);
        }

        // Cusco
        $cusco = Department::firstOrCreate(['nombre' => 'Cusco']);
        $provCusco = Province::firstOrCreate(['department_id' => $cusco->id, 'nombre' => 'Cusco']);
        foreach (['Cusco','San Jerónimo','San Sebastián','Santiago','Wanchaq'] as $d) {
            District::firstOrCreate(['province_id' => $provCusco->id, 'nombre' => $d]);
        }

        // Junín
        $junin = Department::firstOrCreate(['nombre' => 'Junín']);
        $provHuancayo = Province::firstOrCreate(['department_id' => $junin->id, 'nombre' => 'Huancayo']);
        foreach (['Huancayo','El Tambo','Chilca'] as $d) {
            District::firstOrCreate(['province_id' => $provHuancayo->id, 'nombre' => $d]);
        }
    }
}

