<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ForgotPasswordMail;
use App\Models\User;
use App\Http\Requests\Api\V1\Auth\ForgotPasswordRequest;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    public function sendResetToken(ForgotPasswordRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        $token = random_int(100000, 999999);
        $user->password_reset_token = $token;
        $user->password_reset_expires_at = now()->addMinutes(15);
        $user->save();

        // Send reset token via email
        Mail::to($user->email)->send(new ForgotPasswordMail($user->name, $token));

        return response()->json([
            'message' => 'Password reset token sent to your email.',
        ]);
    }
}