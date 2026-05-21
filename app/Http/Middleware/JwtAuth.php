<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class JwtAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $authHeader = $request->header('Authorization', '');
        if (!str_starts_with($authHeader, 'Bearer ')) {
            return response()->json(['message' => 'Missing bearer token.'], 401);
        }

        $token = trim(substr($authHeader, 7));
        if ($token === '') {
            return response()->json(['message' => 'Missing bearer token.'], 401);
        }
        try {
            $payload = app(JwtService::class)->verifyAuthToken($token);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Invalid token.'], 401);
        }

        if (($payload['typ'] ?? null) !== 'auth') {
            return response()->json(['message' => 'Invalid token type.'], 401);
        }

        $userId = (int) ($payload['sub'] ?? 0);
        $user = User::find($userId);
        if (!$user) {
            return response()->json(['message' => 'User not found.'], 401);
        }

        Auth::setUser($user);
        $request->attributes->set('jwt_payload', $payload);

        return $next($request);
    }
}
