<?php

namespace App\Services;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EmailVerificationCodeService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function issue(User $user): string
    {
        $code = (string) random_int(100000, 999999);
        $hash = Hash::make($code);
        Cache::put("email_verification_token", ["email_verification_code:{$user->id}"=>$user->id, 'hash'=>$hash, "attempts"=>0], now()->addMinute(15));
        return $code;
    }

    public function verify(User $user, string $code): bool
    {
        $entry = Cache::get("email_verification_token");
        
    }
}
