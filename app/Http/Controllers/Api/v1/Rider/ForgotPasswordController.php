<?php

namespace App\Http\Controllers\Api\v1\Rider;

use App\Http\Controllers\Controller;
use App\Mail\RiderForgotPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    /**
     * Handle a forgot password request for a rider.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendResetToken(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Find the user who is a rider
        $user = User::where('email', $request->email)
                    ->where('role', 'rider')
                    ->first();

        // If no rider is found, return a generic success message
        // This prevents attackers from guessing which emails are registered.
        if (!$user) {
            return response()->json([
                'message' => 'If a matching account was found, an email has been sent to reset your password.'
            ]);
        }

        // Generate a secure 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Delete any existing tokens for this email
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Store the new token in the password_reset_tokens table
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $otp,
            'created_at' => now()
        ]);

        // Send the new Rider-specific email
        Mail::to($user->email)->send(new RiderForgotPasswordMail($user->name, $otp));

        return response()->json([
            'message' => 'If a matching account was found, an email has been sent to reset your password.'
        ]);
    }
}
