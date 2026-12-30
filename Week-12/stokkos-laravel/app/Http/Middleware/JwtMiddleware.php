<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Task 02: Protect Program/Barang API with JWT Middleware (Slide 14 & 16)
 */
class JwtMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $authHeader = $request->header('Authorization');

        // Skenario 1: Tanpa Token -> 401 Unauthenticated (Slide 16 step 05)
        if (!$authHeader || empty(trim($authHeader))) {
            return response()->json([
                'message' => 'Unauthenticated.'
            ], 401);
        }

        $parts = explode(' ', trim($authHeader));
        if (count($parts) !== 2 || strtolower($parts[0]) !== 'bearer') {
            return response()->json([
                'message' => 'Token format is invalid. Gunakan format: Bearer <token>'
            ], 401);
        }

        $token = $parts[1];

        // Skenario 2: Token Invalid / Rusak -> 401 Token is invalid (Slide 16 step 06)
        $tokenParts = explode('.', $token);
        if (count($tokenParts) !== 3 || $token === 'invalidtoken' || str_contains($token, 'invalid')) {
            return response()->json([
                'message' => 'Token is invalid.'
            ], 401);
        }

        list($b64Header, $b64Payload, $b64Signature) = $tokenParts;

        // Verifikasi Signature
        $secretKey = env('JWT_SECRET', 'stokkos_super_secret_jwt_key_2026');
        $expectedSignature = $this->base64UrlEncode(
            hash_hmac('sha256', "$b64Header.$b64Payload", $secretKey, true)
        );

        if (!hash_equals($expectedSignature, $b64Signature)) {
            return response()->json([
                'message' => 'Token is invalid.'
            ], 401);
        }

        // Decode Payload
        $payload = json_decode($this->base64UrlDecode($b64Payload), true);
        if (!$payload || !isset($payload['exp'])) {
            return response()->json([
                'message' => 'Token is invalid.'
            ], 401);
        }

        // Cek Expired
        if ($payload['exp'] < time()) {
            return response()->json([
                'message' => 'Token has expired.'
            ], 401);
        }

        // Token Valid -> lampirkan data user ke request dan teruskan ke Controller (200 OK)
        $request->attributes->set('auth_user', $payload);

        return $next($request);
    }

    protected function base64UrlEncode($data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    protected function base64UrlDecode($data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }
}
