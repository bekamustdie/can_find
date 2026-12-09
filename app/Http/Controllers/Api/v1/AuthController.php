<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Http\Requests\Api\V1\LoginRequest;
use App\Models\User;
use App\Services\EmailVerificationCodeService;
use App\Http\Resources\Api\V1\MeResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AuthController extends ApiController
{

    private function issueToken(User $user,string $device_name) : string
    {
        return $user->createToken($device_name)->plainTextToken;
    }

    public function register(RegisterRequest $request, EmailVerificationCodeService $emailVerificationCode)
    {
        $data = $request->validated();
        $user = User::create($data);
        $emailVerificationCode->send($user);
        $deviceName = $request->input('device_name', 'web');
        $token = $this->issueToken($user, $deviceName);
        return $this->created([ "user"=> new MeResource($user),"token"=>$token]);
    }

    public function login(LoginRequest $request)
    {   
        $user = User::where("email", $request->validated('email'))->first();
        if ($user === null or !Hash::check($request->validated("password"), $user->password)){
            return $this->notFound(message:"User not found ");
        }
        $deviceName = $request->input('device_name', 'web');
        $token = $this->issueToken($user, $deviceName);
        return $this->success(["user"=>new MeResource($user), "token"=>$token], message:"Login successful");
    }

    public function logout(Request $request){
        $user = $request->user();
        $user->currentAccessToken()->delete();
        return $this->success(message:"Logged out");
    }

    public function me(Request $request)
    {
        $user = $request->user();
        return $this->success(new MeResource($user));
    }
}
