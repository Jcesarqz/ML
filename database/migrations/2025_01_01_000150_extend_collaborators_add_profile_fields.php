<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collaborators', function (Blueprint $table) {
            $table->string('nombre')->nullable()->after('usuario');
            $table->string('apellido')->nullable()->after('nombre');
            $table->string('ruc')->nullable()->after('dni');
            $table->string('sexo')->nullable()->after('email');
            $table->text('direccion')->nullable()->after('sexo');
            $table->text('referencia')->nullable()->after('direccion');
            $table->string('perfil')->nullable()->after('referencia');
        });
    }

    public function down(): void
    {
        Schema::table('collaborators', function (Blueprint $table) {
            $table->dropColumn(['nombre','apellido','ruc','sexo','direccion','referencia','perfil']);
        });
    }
};

