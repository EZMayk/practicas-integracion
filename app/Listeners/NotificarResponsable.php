<?php

namespace App\Listeners;

use App\Events\SolicitudCreada;
use App\Models\NotificacionSimulada;
use Illuminate\Support\Facades\Log;

class NotificarResponsable
{
    public function handle(SolicitudCreada $evento): void
    {
        NotificacionSimulada::create([
            'solicitud_id' => $evento->solicitudId,
            'correlation_id' => $evento->correlationId,
            'destinatario' => 'responsable@ejemplo.local',
            'mensaje' => 'Nueva solicitud #'.$evento->solicitudId,
            'fecha_evento' => $evento->fecha,
        ]);

        Log::info('Notificación simulada registrada', [
            'solicitud_id' => $evento->solicitudId,
            'correlation_id' => $evento->correlationId,
        ]);
    }
}
