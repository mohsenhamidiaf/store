<?php

namespace App\Services;

use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class OtpService 
{
    public function generate(string $phone){
        OtpCode::where('phone', $phone)->delete();
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::create([
            'phone'     => $phone,
            'code'      => $code,
            'expires_at'=> Carbon::now()->addMinutes(2),
        ]);
        Log::info("OTP for {$phone}: {$code}");
        return $code;
    }

    public function verify(string $phone, string $code): bool {
        $otp = OtpCode::where('phone', $phone)
            ->where('code', $code)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if($otp) {
            $otp->delete();
            return true;
        }
        return false;
    }


}