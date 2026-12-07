<?php

namespace App\Http\Controllers\Api\V1;

// use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\MeResource;
use App\Services\EmailVerificationCodeService;
use App\Models\User;
use App\Http\Requests\Api\V1\VerifyEmailRequest;
use Illuminate\Container\Attributes\CurrentUser;

class EmailVerificationController extends ApiController
{
	public function __construct(private EmailVerificationCodeService $service){}

	public function verify(VerifyEmailRequest $request) 
	{
		$user = $request->user();
		if ($user->hasVerifiedEmail()){
			return $this->success(message:"Email already verified");
		}
		$result = $this->service->verify($user, $request->validated("code"));
		if (!$result){
			return $this->error(message:"Invalid or expired code", code:422);
		}
		$user->markEmailAsVerified();
		return $this->success(new MeResource($user), message:"Email verified successfully");

	}
	public function resend(#[CurrentUser] User $user){
		if ($user->hasVerifiedEmail()){
			return $this->success(message:'This email is already verified');
		}
		$user->sendEmailVerificationNotification();
		return $this->success(new MeResource($user), message: "Verification code sent check your email");

	}
}
