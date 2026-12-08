<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    public function health(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'instance_id' => config('app.instance_id'),
            'correlation_id' => $request->attributes->get('correlation_id'),
        ]);
    }

    public function ready(Request $request): JsonResponse
    {
        try {
            DB::select('SELECT 1');

            return response()->json([
                'ready' => true,
                'instance_id' => config('app.instance_id'),
                'correlation_id' => $request->attributes->get('correlation_id'),
            ]);
        } catch (Throwable) {
            return response()->json([
                'ready' => false,
                'instance_id' => config('app.instance_id'),
                'correlation_id' => $request->attributes->get('correlation_id'),
            ], 503);
        }
    }
}
