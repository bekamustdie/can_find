<?php

namespace App\Services;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;


class EmailVerificationCodeService
{
    private function key (User $user) :string 
    {
        $key = "email_verification_code:{$user->id}";
        return $key;
    }

    public function issue(User $user): string
    {
        $code = (string) random_int(100000, 999999);
        $hash = Hash::make($code);
        $expiresAt = now()->addMinutes(15);
        Cache::put($this->key($user), ['hash'=>$hash, 'user_id'=>$user->id, "attempts"=>0, "expires_at" => $expiresAt->timestamp], $expires_at);
        return $code;
    }

    public function verify(User $user, string $code): bool
    {   
        $entry = Cache::get($this->key($user));

        if ($entry === null ){
            return false;
        }

        if ($entry["attempts"] >= 5){
            Cache::forget($this->key($user));
            return false;
        }
        
        
        if (!Hash::check($code, $entry['hash'])){
            $entry["attempts"]++;
            Cache::put($this->key($user), $entry, Carbon::createFromTimestamp($entry['expires_at']));
            return false;
        }
        
        
        Cache::forget($this->key($user));
        return true;
    }
}
