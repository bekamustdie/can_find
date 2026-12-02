<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Models\User;
use App\Services\EmailVerificationCodeService;

class AuthController extends ApiController
{
    public function register(RegisterRequest $request, EmailVerificationCodeService $emailVerificationCode)
    {
        $data = $request->validated();
        $user = User::create($data);
        $emailVerificationCode->send($user);
        return $this->created();
        
    }
}
