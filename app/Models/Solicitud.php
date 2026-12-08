<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Solicitud extends Model
{
    protected $table = 'solicitudes';

    protected $fillable = ['asunto', 'correlation_id'];

    public function auditorias(): HasMany
    {
        return $this->hasMany(Auditoria::class);
    }

    public function notificaciones(): HasMany
    {
        return $this->hasMany(NotificacionSimulada::class);
    }
}
