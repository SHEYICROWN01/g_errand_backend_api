<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    public function reset(ResetPasswordRequest $request)
    {
        $user = User::where('email', $request->email)
            ->where('password_reset_token', $request->reset_token)
            ->first();

        if (!$user) {
            return response()->json([
                'message' => 'Invalid or expired reset token.',
            ], 400);
        }

        if (now()->greaterThan($user->password_reset_expires_at)) {
            return response()->json([
                'message' => 'Reset token has expired. Please request a new one.',
            ], 400);
        }

        $user->password = Hash::make($request->new_password);
        $user->password_reset_token = null;
        $user->password_reset_expires_at = null;
        $user->save();

        return response()->json([
            'message' => 'Password has been reset successfully.',
        ]);
    }
}