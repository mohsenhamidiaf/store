<?php

namespace App\Services;

use App\Models\OtpCode;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OtpService
{
    /**
     * Generate and store a new OTP.
     */
    public function generate(string $phone): string
    {
        return DB::transaction(function () use ($phone) {

            // Remove previous codes for this phone.
            OtpCode::where('phone', $phone)->delete();

            // Generate a six-digit code.
            $code = str_pad(
                (string) random_int(0, 999999),
                6,
                '0',
                STR_PAD_LEFT
            );

            OtpCode::create([
                'phone' => $phone,
                'code' => $code,
                'expires_at' => now()->addMinutes(2),
            ]);

            return $code;
        });
    }

    /**
     * Verify an OTP and consume it after successful verification.
     */
    public function verify(string $phone, string $code): bool
    {
        return DB::transaction(function () use ($phone, $code) {

            $otp = OtpCode::where('phone', $phone)
                ->where('code', $code)
                ->where('expires_at', '>', Carbon::now())
                ->lockForUpdate()
                ->first();

            if (!$otp) {
                return false;
            }

            // A successfully verified code cannot be reused.
            $otp->delete();

            return true;
        });
    }
}
