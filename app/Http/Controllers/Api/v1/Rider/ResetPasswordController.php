<?php

namespace App\Http\Controllers\Api\v1\Rider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Rider\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    /**
     * Reset the rider's password.
     *
     * @param  \App\Http\Requests\Api\v1\Rider\ResetPasswordRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function reset(ResetPasswordRequest $request)
    {
        // Get validated data
        $validated = $request->validated();

        // 1. Find the password reset token record
        $tokenData = DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->where('token', $validated['token'])
            ->first();

        // 2. Check if the token is valid and not expired (e.g., within 10 minutes)
        if (!$tokenData || Carbon::parse($tokenData->created_at)->addMinutes(10)->isPast()) {
            return response()->json(['message' => 'The provided token is invalid or has expired.'], 400);
        }

        // 3. Find the user and ensure they are a rider
        $user = User::where('email', $validated['email'])->where('role', 'rider')->first();
        if (!$user) {
            return response()->json(['message' => 'No matching rider account was found.'], 404);
        }

        // 4. Update the user's password
        $user->password = Hash::make($validated['password']);
        $user->save();

        // 5. Delete the used token from the database
        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        return response()->json(['message' => 'Your password has been reset successfully. You can now log in.']);
    }
}

