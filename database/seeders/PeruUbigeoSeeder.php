<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class PeruUbigeoSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'Amazonas','Áncash','Apurímac','Arequipa','Ayacucho','Cajamarca','Callao','Cusco','Huancavelica','Huánuco',
            'Ica','Junín','La Libertad','Lambayeque','Lima','Loreto','Madre de Dios','Moquegua','Pasco','Piura',
            'Puno','San Martín','Tacna','Tumbes','Ucayali',
        ];

        foreach ($departments as $name) {
            Department::firstOrCreate(['nombre' => $name]);
        }
    }
}

