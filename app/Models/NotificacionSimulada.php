<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificacionSimulada extends Model
{
    protected $table = 'notificaciones_simuladas';
    protected $fillable = ['solicitud_id', 'correlation_id', 'destinatario', 'mensaje', 'fecha_evento'];
}
