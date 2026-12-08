<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auditoria extends Model
{
    protected $table = 'auditorias';
    protected $fillable = ['solicitud_id', 'correlation_id', 'accion', 'fecha_evento'];
}
