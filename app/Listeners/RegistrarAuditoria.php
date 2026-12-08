<?php

namespace App\Listeners;

use App\Events\SolicitudCreada;
use App\Models\Auditoria;
use Illuminate\Support\Facades\Log;

class RegistrarAuditoria
{
    public function handle(SolicitudCreada $evento): void
    {
        Auditoria::create([
            'solicitud_id' => $evento->solicitudId,
            'correlation_id' => $evento->correlationId,
            'accion' => 'solicitud_creada',
            'fecha_evento' => $evento->fecha,
        ]);

        Log::info('Auditoría registrada', [
            'solicitud_id' => $evento->solicitudId,
            'correlation_id' => $evento->correlationId,
        ]);
    }
}
