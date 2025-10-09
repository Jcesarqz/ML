<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('apellido')->nullable()->after('nombre');
            $table->string('ruc')->nullable()->after('dni');
            $table->string('sexo')->nullable()->after('email');
            $table->string('departamento')->nullable()->after('sexo');
            $table->string('provincia')->nullable()->after('departamento');
            $table->string('distrito')->nullable()->after('provincia');
            $table->string('conyuge')->nullable()->after('distrito');
            $table->text('direccion')->nullable()->after('telefono2');
            $table->text('referencia')->nullable()->after('direccion');
            $table->string('ubicacion')->nullable()->after('referencia');
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['apellido','ruc','sexo','departamento','provincia','distrito','conyuge','direccion','referencia','ubicacion']);
        });
    }
};

