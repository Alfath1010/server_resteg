<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Login staff using staff ID and password.
     * Request: { id_staff: int, password: string }
     * Response: 200 { user, token } or 401
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'id_staff' => 'required|integer',
            'password' => 'required|string',
        ]);

        $user = Staff::find($data['id_staff']);
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('staff-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Logout current token (requires auth:sanctum)
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) {
            // Revoke current access token
            $request->user()->currentAccessToken()->delete();
            return response()->json(['message' => 'Logged out']);
        }

        return response()->json(['message' => 'No authenticated user'], 401);
    }
}
