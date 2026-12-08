<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('solicitudes', function (Blueprint $table): void {
            $table->id();
            $table->string('asunto');
            $table->uuid('correlation_id')->unique();
            $table->timestamps();
        });

        Schema::create('auditorias', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('solicitudes')->cascadeOnDelete();
            $table->uuid('correlation_id');
            $table->string('accion');
            $table->timestamp('fecha_evento');
            $table->timestamps();
        });

        Schema::create('notificaciones_simuladas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('solicitudes')->cascadeOnDelete();
            $table->uuid('correlation_id');
            $table->string('destinatario');
            $table->string('mensaje');
            $table->timestamp('fecha_evento');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones_simuladas');
        Schema::dropIfExists('auditorias');
        Schema::dropIfExists('solicitudes');
    }
};
