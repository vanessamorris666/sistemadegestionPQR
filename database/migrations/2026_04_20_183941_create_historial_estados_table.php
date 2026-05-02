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
        Schema::create('historial_estados', function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId('queja_id')
                ->constrained('quejas')
                ->cascadeOnDelete();
            $table->enum('estado_anterior', [
                'recibida', 'en_proceso', 'resuelta', 'cerrada'
            ]);
            $table->enum('estado_nuevo', [
                'recibida', 'en_proceso', 'resuelta', 'cerrada'
            ]);
            $table
                ->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_estados');
    }
};
