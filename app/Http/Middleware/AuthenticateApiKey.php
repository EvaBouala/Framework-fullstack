<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('x-api-key');

        if (! is_string($key) || $key === '') {
            return response()->json(['message' => 'Unauthenticated.'], Response::HTTP_UNAUTHORIZED);
        }

        $keyHash = 'sha256:'.hash('sha256', $key);
        $apiKey = ApiKey::query()->with('user')->where('key', $keyHash)->first();

        if (! $apiKey || ! $apiKey->user) {
            return response()->json(['message' => 'Unauthenticated.'], Response::HTTP_UNAUTHORIZED);
        }

        $request->setUserResolver(static fn () => $apiKey->user);

        return $next($request);
    }
}
