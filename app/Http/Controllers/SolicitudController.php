<?php

namespace App\Http\Controllers;

use App\Events\SolicitudCreada;
use App\Models\Solicitud;
use DateTimeImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SolicitudController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'asunto' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        $solicitud = DB::transaction(fn () => Solicitud::create([
            'asunto' => $datos['asunto'],
            'correlation_id' => (string) Str::uuid(),
        ]));

        event(new SolicitudCreada(
            $solicitud->id,
            new DateTimeImmutable($solicitud->created_at->toIso8601String()),
            $solicitud->correlation_id,
        ));

        return response()->json([
            'message' => 'Solicitud creada',
            'data' => $solicitud->load(['auditorias', 'notificaciones']),
        ], 201);
    }

    public function show(Solicitud $solicitud): JsonResponse
    {
        return response()->json([
            'data' => $solicitud->load(['auditorias', 'notificaciones']),
        ]);
    }
}
