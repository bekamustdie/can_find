<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Models\User;
use App\Services\EmailVerificationCodeService;
use App\Http\Resources\Api\V1\MeResource;


class AuthController extends ApiController
{
    public function register(RegisterRequest $request, EmailVerificationCodeService $emailVerificationCode)
    {
        $data = $request->validated();
        $user = User::create($data);
        $emailVerificationCode->send($user);
        $deviceName = $request->input('device_name', 'web');
        $token = $user->createToken($deviceName)->plainTextToken;
        return $this->created([ "user"=> new MeResource($user),"token"=>$token]);
        
    }
}
