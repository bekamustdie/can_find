<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Models\User;
use App\Services\EmailVerificationCodeService;

class AuthController extends Controller
{
    public function register(RegisterRequest $request, EmailVerificationCodeService $emailVerificationCode)
    {
        $data = $request->validated();
        $user = User::create($data);
        $code = $emailVerificationCode->issue($user);
        dd($code);
        // $user->;
        
    }
}
