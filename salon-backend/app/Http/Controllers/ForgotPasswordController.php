<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use App\Models\Customer;
use App\Models\CustomerPasswordOtp;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function requestOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:customers,email'
            ]);

            $otp = rand(100000, 999999);

            CustomerPasswordOtp::updateOrCreate(
                ['email' => $request->email],
                [
                    'otp' => $otp,
                    'expires_at' => now()->addMinutes(10)
                ]
            );

            // Send email
            Mail::raw("Your OTP is: $otp", function ($message) use ($request) {
                $message->to($request->email)
                    ->subject('Your OTP for Password Reset');
            });

            return response()->json(['message' => 'OTP sent to email.']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to send OTP. Please try again later.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:customers,email',
            'otp' => 'required|digits:6'
        ]);

        $otpEntry = CustomerPasswordOtp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>=', now())
            ->first();

        if (!$otpEntry) {
            return response()->json(['message' => 'Invalid or expired OTP.'], 422);
        }

        return response()->json(['message' => 'OTP verified.']);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:customers,email',
            'otp' => 'required|digits:6',
            'password' => 'required|confirmed|min:8'
        ]);

        $otpEntry = CustomerPasswordOtp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>=', now())
            ->first();

        if (!$otpEntry) {
            return response()->json(['message' => 'Invalid or expired OTP.'], 422);
        }

        $customer = Customer::where('email', $request->email)->first();
        $customer->password = Hash::make($request->password);
        $customer->save();

        // Remove OTP after successful reset
        $otpEntry->delete();

        return response()->json(['message' => 'Password successfully reset.']);
    }
}
