<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;

/**
 * The signed-in user about themself (register, me).
 * Same fields as the public UserResource, plus private ones such as email.
 */
class MeResource extends UserResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'email' => $this->email,
        ];  
    }
}
