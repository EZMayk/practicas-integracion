<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CorrelateProbe
{
    public function handle(Request $request, Closure $next): Response
    {
        $providedId = $request->header('X-Correlation-ID');
        $correlationId = is_string($providedId) && preg_match('/\A[A-Za-z0-9._-]{1,64}\z/D', $providedId)
            ? $providedId
            : (string) Str::uuid();

        $request->attributes->set('correlation_id', $correlationId);

        $response = $next($request);
        $response->headers->set('X-Correlation-ID', $correlationId);
        $response->headers->set('X-Instance-ID', (string) config('app.instance_id'));

        $context = [
            'correlation_id' => $correlationId,
            'timestamp' => now()->toIso8601String(),
            'route' => $request->path(),
            'http_status' => $response->getStatusCode(),
            'result' => $response->isSuccessful() ? 'ok' : 'unavailable',
            'instance_id' => config('app.instance_id'),
        ];

        if ($response->isSuccessful()) {
            Log::info('health_probe', $context);
        } else {
            Log::warning('health_probe', $context);
        }

        return $response;
    }
}
