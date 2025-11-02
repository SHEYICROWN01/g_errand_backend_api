<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PaymentMethod; // Assuming a PaymentMethod model
use Paystack; // Make sure this is correctly configured in Laravel

class PaymentController extends Controller
{
   
    public function storeCard(Request $request)
    {
      
        $request->validate([
            'email' => 'required|email',
            'authorization_code' => 'required|string',
            'card_type' => 'required|string',
            'last_four' => 'required|string',
            'exp_month' => 'required|string',
            'exp_year' => 'required|string',
        ]);
        
        $user = Auth::user();
        
        $paymentMethod = $user->paymentMethods()->create([
            'authorization_code' => $request->input('authorization_code'),
            'email' => $request->input('email'),
            'card_type' => $request->input('card_type'),
            'last_four' => $request->input('last_four'),
            'exp_month' => $request->input('exp_month'),
            'exp_year' => $request->input('exp_year'),
            'is_default' => $user->paymentMethods()->count() == 0, 
        ]);
        
        return response()->json([
            'message' => 'Card saved successfully.',
            'data' => $paymentMethod,
        ], 201);
    }

 
    public function chargeCard(Request $request)
    {
        // 1. Validate the request data.
        $request->validate([
            'amount' => 'required|numeric|min:100', // Amount in kobo
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);
        
        $user = Auth::user();
        $amount = $request->input('amount');
        $paymentMethodId = $request->input('payment_method_id');
        
        $paymentMethod = $user->paymentMethods()->findOrFail($paymentMethodId);
        
        // 2. Charge the card using Paystack
        try {
            $charge = Paystack::transaction()->charge([
                'email' => $user->email,
                'amount' => $amount, // Amount in kobo
                'authorization_code' => $paymentMethod->authorization_code,
                'currency' => 'NGN',
            ]);
            
            if ($charge['status']) {
                return response()->json([
                    'message' => 'Charge successful.',
                    'data' => $charge['data'],
                ]);
            } else {
                return response()->json([
                    'message' => 'Charge failed: ' . $charge['message'],
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while processing the payment.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function initializeTransaction(Request $request)
    {
        $user = Auth::user();

        // You should validate the amount if it's passed from the client
        $amountInKobo = 50000; // Example: 500 NGN in kobo

        try {
            $response = Paystack::transaction()->initialize([
                'email' => $user->email,
                'amount' => $amountInKobo,
                'currency' => 'NGN',
                'callback_url' => 'https://example.com/paystack-callback', // A callback URL is required
            ]);
            
            if ($response['status']) {
                return response()->json([
                    'message' => 'Transaction initialized.',
                    'access_code' => $response['data']['access_code'],
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to initialize transaction.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function handleCallback(Request $request)
{
    $reference = $request->query('reference');
    // Your verification logic here...
    return response()->json(['message' => 'Payment callback received.']);
}
}