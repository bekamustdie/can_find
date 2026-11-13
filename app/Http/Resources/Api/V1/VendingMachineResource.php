<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendingMachineResource extends JsonResource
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
            "distance_m" => $this->whenHas("distance_m"),
            "company"=> $this->whenLoaded("company" , fn()=>[
                "id"=> $this->company->id,
                "slug"=> $this->company->slug,
                "name_en"=> $this->company->name_en,
                "name_ja"=> $this->company->name_ja
                // "logo_path"=> $this->company->logo_path
            ]),
            "location"=>$this->location,
            "landmark"=>$this->landmark,
            "address"=>$this->address,
            "payment_methods"=>$this->payment_methods,
            "is_indoor"=>$this->is_indoor,
            "last_verified_at"=>$this->last_verified_at
        ];
    }
}
