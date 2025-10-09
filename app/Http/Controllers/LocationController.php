<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Province;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LocationController extends Controller
{
    private function importCsv(string $csv, bool $truncate = false): array
    {
        if ($truncate) {
            $driver = DB::getDriverName();
            if ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = OFF');
            } else {
                Schema::disableForeignKeyConstraints();
            }
            District::query()->delete();
            Province::query()->delete();
            Department::query()->delete();
            if ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = ON');
            } else {
                Schema::enableForeignKeyConstraints();
            }
        }

        $lines = preg_split('/\r?\n/', trim($csv));
        if (count($lines) < 2) return ['d'=>0,'p'=>0,'di'=>0];

        $header = array_map(fn($v) => strtolower(trim($v)), str_getcsv(array_shift($lines)));
        $map = function(array $values) use ($header) {
            $row = [];
            foreach ($header as $i => $key) { $row[$key] = $values[$i] ?? ''; }
            return $row;
        };

        $deptCache = [];
        $provCache = [];
        $dCount=$pCount=$diCount=0;

        foreach ($lines as $line) {
            if (trim($line) === '') continue;
            $data = $map(str_getcsv($line));
            $dName = trim($data['department_name'] ?? $data['departamento'] ?? '');
            $pName = trim($data['province_name'] ?? $data['provincia'] ?? '');
            $diName = trim($data['district_name'] ?? $data['distrito'] ?? '');
            if ($dName === '' || $pName === '' || $diName === '') continue;

            $dKey = mb_strtoupper($dName);
            if (!isset($deptCache[$dKey])) {
                $dept = Department::firstOrCreate(['nombre' => $dName]);
                $deptCache[$dKey] = $dept->id; $dCount++;
            }
            $deptId = $deptCache[$dKey];

            $pKey = $deptId.'|'.mb_strtoupper($pName);
            if (!isset($provCache[$pKey])) {
                $prov = Province::firstOrCreate(['department_id' => $deptId, 'nombre' => $pName]);
                $provCache[$pKey] = $prov->id; $pCount++;
            }
            $provId = $provCache[$pKey];

            if (!District::where('province_id', $provId)->where('nombre', $diName)->exists()) {
                District::create(['province_id' => $provId, 'nombre' => $diName]);
                $diCount++;
            }
        }

        return ['d'=>$dCount,'p'=>$pCount,'di'=>$diCount];
    }

    public function departments()
    {
        // Solo devolver datos. La importación debe hacerse por comando o por la página /config/ubigeo.
        return response()->json(Department::orderBy('nombre')->get(['id','nombre']));
    }

    public function provinces(Request $request)
    {
        $departmentId = (int) $request->integer('department_id');
        return response()->json(Province::where('department_id', $departmentId)->orderBy('nombre')->get(['id','nombre','department_id']));
    }

    public function districts(Request $request)
    {
        $provinceId = (int) $request->integer('province_id');
        return response()->json(District::where('province_id', $provinceId)->orderBy('nombre')->get(['id','nombre','province_id']));
    }

    public function importFromCsvText(Request $request)
    {
        $request->validate(['csv' => 'required|string', 'truncate' => 'nullable']);
        $csv = (string) $request->input('csv');
        $truncate = (bool) $request->boolean('truncate');
        $res = $this->importCsv($csv, $truncate);
        return back()->with('status', "Importación completada. Departamentos: {$res['d']}, Provincias: {$res['p']}, Distritos: {$res['di']}");
    }
}
