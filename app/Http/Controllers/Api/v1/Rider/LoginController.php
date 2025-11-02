<?php

namespace App\Http\Controllers\Api\v1\Rider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Rider\LoginRiderRequest;
use App\Http\Resources\RiderResource; // <-- Import the new resource
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class LoginController extends Controller
{
    /**
     * Handle a login request for a rider.
     *
     * @param  \App\Http\Requests\Api\v1\Rider\LoginRiderRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(LoginRiderRequest $request)
    {
        $credentials = $request->validated();

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (! $user->hasRole('Rider')) {
            return response()->json(['message' => 'Access denied. Not a rider account.'], 403);
        }

        if (!is_null($user->disabled_at)) {
            return response()->json([
                'message' => 'Your account has been suspended. Please contact support.',
            ], 403);
        }

        // --- TEMPORARILY DISABLED FOR TESTING ---
        /*
        $profile = $user->riderProfile;
        if ($profile->verification_status !== 'approved') {
            $message = 'Your account is pending verification. Please wait for an admin to approve your application.';
            if ($profile->verification_status === 'rejected') {
                $message = 'Your verification was rejected. Please contact support for more information.';
            }
            return response()->json(['message' => $message], 403);
        }
        */

        if (is_null($user->email_verified_at)) {
            return response()->json([
                'message' => 'Please verify your email first.',
            ], 403);
        }

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'message' => 'Login successful',
            'access_token' => $token,
            'token_type' => 'Bearer',
            // This is the fix: We use the resource to format the user data.
            'user' => new RiderResource($user->load('riderProfile')),
        ]);
    }
}
