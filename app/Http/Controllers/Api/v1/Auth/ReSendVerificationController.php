<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\ReSendVerificationRequest;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class ReSendVerificationController extends Controller
{
    public function resend(ReSendVerificationRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user->email_verified_at) {
            return response()->json([
                'message' => 'Email is already verified.',
            ], 400);
        }

        $otp = random_int(1000, 9999);
        $user->email_verification_token = $otp;
        $user->email_verification_expires_at = now()->addMinutes(9);
        $user->save();

        Mail::to($user->email)->send(new \App\Mail\VerifyEmail($user, $otp));

        return response()->json([
            'message' => 'Verification email re-sent successfully.',
        ]);
    }
}