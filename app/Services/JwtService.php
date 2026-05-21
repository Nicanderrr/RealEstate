<?php

namespace App\Services;

use App\Models\User;
use App\Models\Visit;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Str;

class JwtService
{
    public function issueAuthToken(User $user): string
    {
        $now = time();
        $payload = [
            'iss' => config('app.url'),
            'sub' => (string) $user->id,
            'iat' => $now,
            'exp' => $now + (int) config('security.jwt_ttl', 3600),
            'typ' => 'auth',
            'role' => $user->role,
            'estate_id' => $user->estate_id,
        ];

        return JWT::encode($payload, $this->secret(), 'HS256');
    }

    public function verifyAuthToken(string $token): array
    {
        $decoded = JWT::decode($token, new Key($this->secret(), 'HS256'));
        return (array) $decoded;
    }

    public function issueVisitToken(Visit $visit): string
    {
        $now = time();
        $payload = [
            'iss' => config('app.url'),
            'sub' => (string) $visit->id,
            'iat' => $now,
            'exp' => $visit->expiry_time->getTimestamp(),
            'typ' => 'visit',
            'visit_id' => $visit->id,
            'visit_code' => $visit->visit_code,
            'estate_id' => $visit->estate_id,
            'jti' => Str::uuid()->toString(),
        ];

        return JWT::encode($payload, $this->secret(), 'HS256');
    }

    public function verifyVisitToken(string $token): array
    {
        $decoded = JWT::decode($token, new Key($this->secret(), 'HS256'));
        return (array) $decoded;
    }

    private function secret(): string
    {
        $secret = config('security.jwt_secret');
        if (!is_string($secret) || $secret === '') {
            throw new \RuntimeException('JWT secret is not configured.');
        }

        return $secret;
    }
}
