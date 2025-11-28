<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicitudes', function (Blueprint $table) {
            $table->decimal('riesgo_score', 5, 4)->nullable()->after('estado');
            $table->string('riesgo_label')->nullable()->after('riesgo_score');
            $table->string('riesgo_version', 50)->nullable()->after('riesgo_label');
            $table->json('riesgo_explicacion')->nullable()->after('riesgo_version');
            $table->timestamp('riesgo_predicho_en')->nullable()->after('riesgo_explicacion');
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes', function (Blueprint $table) {
            $table->dropColumn([
                'riesgo_score',
                'riesgo_label',
                'riesgo_version',
                'riesgo_explicacion',
                'riesgo_predicho_en',
            ]);
        });
    }
};

