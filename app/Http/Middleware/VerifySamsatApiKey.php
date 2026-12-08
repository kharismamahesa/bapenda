<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySamsatApiKey
{
    /**
     * Validasi API Key untuk endpoint API Samsat UPT.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expectedKey = (string) config('services.samsat.api_key');

        if ($expectedKey === '') {
            return response()->json([
                'success' => false,
                'message' => 'Samsat API key belum dikonfigurasi di server.',
            ], 500);
        }

        $providedKey = $request->header('X-API-Key')
            ?? $request->bearerToken()
            ?? $request->input('api_key');

        if (! is_string($providedKey) || $providedKey === '' || ! hash_equals($expectedKey, $providedKey)) {
            return response()->json([
                'success' => false,
                'message' => 'API key tidak valid atau tidak ditemukan.',
            ], 401);
        }

        return $next($request);
    }
}
