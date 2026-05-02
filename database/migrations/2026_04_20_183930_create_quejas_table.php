<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('quejas', function (Blueprint $table) {
            $table->id();
            $table->string('radicado')->unique();
            $table
                ->foreignId('ciudadano_id')
                ->constrained('ciudadanos')
                ->cascadeOnDelete();
            $table->enum('tipo_solicitud', [
                'petición', 'queja', 'reclamo'
            ])->default('queja');
            $table->text('descripcion');
            $table->enum('estado_actual', [
                'recibida', 'en_proceso', 'resuelta', 'cerrada'
            ])->default('recibida');
            $table
                ->foreignId('inspector_id')
                ->nullable()
                ->constrained('inspectores')
                ->nullOnDelete();
            $table->timestamp('fecha_asignacion')->nullable();
            $table->timestamp('fecha_resolucion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quejas');
    }
};
