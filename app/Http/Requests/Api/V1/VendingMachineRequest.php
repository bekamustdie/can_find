<?php

namespace App\Http\Requests\Api\V1;


use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VendingMachineRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "location"=>["required", "array:lat,lng"],
            "location.lat"=>["required", Rule::numeric()->between(-90, 90)],
            "location.lng"=>["required", Rule::numeric()->between(-180, 180)],
            "landmark"=>["nullable", "string", "max:255"],
            "address"=>["nullable", "string", "max:255"],
            "company_id"=>["nullable","integer", Rule::exists("companies", "id")],
            "payment_methods"=>["nullable","array"],
            "payment_methods.*"=>["string",Rule::in("cash","ic", "qr"), "distinct"],
            "is_indoor"=>["nullable", "boolean"]
        ];
    }
}
