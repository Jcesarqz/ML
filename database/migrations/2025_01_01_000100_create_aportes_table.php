<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aportes', function (Blueprint $table) {
            $table->id();
            $table->string('usuario');
            $table->string('motivo');
            $table->decimal('monto', 12, 2);
            $table->string('condicion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aportes');
    }
};

