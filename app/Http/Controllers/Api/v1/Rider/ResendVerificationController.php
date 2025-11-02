<?php

namespace App\Http\Controllers\Api\v1\Rider;

use App\Http\Controllers\Controller;
use App\Mail\VerifyRiderEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ResendVerificationController extends Controller
{
    /**
     * Resend the email verification OTP for a rider.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function resend(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)
                    ->where('role', 'rider')
                    ->first();

        if (!$user) {
            return response()->json(['message' => 'No matching rider account was found.'], 404);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json(['message' => 'This email address has already been verified.'], 400);
        }

        // Generate and save a new OTP
        $otp = random_int(1000, 9999);
        $user->email_verification_token = $otp;
        $user->email_verification_expires_at = now()->addMinutes(10);
        $user->save();

        // Resend the Rider-specific verification email
        Mail::to($user->email)->send(new VerifyRiderEmail($user, $otp));

        return response()->json(['message' => 'A new verification OTP has been sent to your email address.']);
    }
}
