<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Task 01: Implement JWT Login (Slide 13)
 * Endpoint: POST /api/login, GET /api/me, POST /api/logout
 */
class AuthController extends Controller
{
    /**
     * POST /api/login
     * Request: email, password
     * Response: 200 OK + access_token, token_type, user
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        // Verifikasi User & Password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah.'
            ], 401);
        }

        // Generate JWT Token (Tymon JWTAuth atau Native HS256 Token)
        $token = $this->generateJwtToken($user);

        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => 3600,
            'user'         => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ]
        ], 200);
    }

    /**
     * GET /api/me (Protected Route)
     */
    public function me(Request $request)
    {
        $user = $request->get('auth_user');

        return response()->json([
            'user' => $user
        ], 200);
    }

    /**
     * POST /api/logout (Protected Route)
     */
    public function logout(Request $request)
    {
        return response()->json([
            'message' => 'Successfully logged out.'
        ], 200);
    }

    /**
     * Helper Generator Token JWT HS256 Standard
     */
    protected function generateJwtToken($user): string
    {
        $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
        $payload = json_encode([
            'iss'    => 'stokkos-api',
            'iat'    => time(),
            'exp'    => time() + 3600,
            'userId' => $user->id,
            'email'  => $user->email,
            'name'   => $user->name,
        ]);

        $b64Header = $this->base64UrlEncode($header);
        $b64Payload = $this->base64UrlEncode($payload);

        $secretKey = env('JWT_SECRET', 'stokkos_super_secret_jwt_key_2026');
        $signature = hash_hmac('sha256', "$b64Header.$b64Payload", $secretKey, true);
        $b64Signature = $this->base64UrlEncode($signature);

        return "$b64Header.$b64Payload.$b64Signature";
    }

    protected function base64UrlEncode($data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
