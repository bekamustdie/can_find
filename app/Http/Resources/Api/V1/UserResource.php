<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" =>$this->id,
            "name" =>$this->name,
            "role" =>$this->role,
            "reputation" =>$this->reputation,
            "email" =>$this->when($request->user()?->id === $this->id, $this->email),
            "email_verified" =>$this->hasVerifiedEmail(),
            "created_at" =>$this->created_at,
            "submissions_count" =>$this->whenCounted("submissions"),

        ];
    }
}
