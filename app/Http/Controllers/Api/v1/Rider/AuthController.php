<?php

namespace App\Http\Controllers\Api\v1\Rider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Rider\RegisterRiderRequest;
use App\Mail\VerifyRiderEmail;
use App\Models\RiderProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str; // <-- Import the Str helper
use Tymon\JWTAuth\Facades\JWTAuth; // <-- Import JWTAuth

class AuthController extends Controller
{
    /**
     * Handle a registration request for a new rider.
     */

     public function register(RegisterRiderRequest $request)
     {
         $validatedData = $request->validated();
 
         try {
             DB::beginTransaction();
 
             $user = User::create([
                 'name' => $validatedData['name'],
                 'email' => $validatedData['email'],
                 'phone' => $validatedData['phone'],
                 'password' => Hash::make($validatedData['password']),
             ]);
 
             // Assign the 'Rider' role
             $user->assignRole('Rider');
 
             do {
                 $riderId = 'GR-' . strtoupper(Str::random(6));
             } while (RiderProfile::where('rider_id', $riderId)->exists());
 
             // Create the profile with only the essential info
             $user->riderProfile()->create([
                 'rider_id' => $riderId,
             ]);
 
             $otp = random_int(1000, 9999);
             $user->email_verification_token = $otp;
             $user->email_verification_expires_at = now()->addMinutes(10);
             $user->save();
 
             Mail::to($user->email)->send(new VerifyRiderEmail($user, $otp));
 
             DB::commit();
 
             return response()->json([
                 'message' => 'Rider registered successfully. Please verify your email with the OTP sent.',
             ], 201);
 
         } catch (\Exception $e) {
             DB::rollBack();
             return response()->json([
                 'message' => 'Registration failed. Please try again.',
                 'error' => $e->getMessage(),
             ], 500);
         }
     }

    /**
     * Verify the rider's email using OTP.
     */
    public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|digits:4',
        ]);

        $user = User::where('email', $request->email)
            ->where('email_verification_token', $request->otp)
            ->where('role', 'rider')
            ->first();

        if (!$user) {
            return response()->json(['message' => 'Invalid OTP.'], 400);
        }

        if ($user->email_verification_expires_at && now()->greaterThan($user->email_verification_expires_at)) {
            return response()->json(['message' => 'OTP has expired.'], 400);
        }

        $user->email_verified_at = now();
        $user->email_verification_token = null;
        $user->email_verification_expires_at = null;
        $user->save();

        // This is a proactive fix to ensure it uses JWT, consistent with your login controller
        $token = JWTAuth::fromUser($user);

        return response()->json([
            'message' => 'Email verified successfully. You can now log in.',
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }
}
