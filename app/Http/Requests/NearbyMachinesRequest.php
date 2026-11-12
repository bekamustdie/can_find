<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NearbyMachinesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "lat" => ["required", Rule::numeric()->between(-90, 90)],
            "lng" => ["required", Rule::numeric()->between(-180, 180)],
            "radius" => ["sometimes", Rule::numeric()->between(50, 5000)],
            "drinks"=> ["sometimes", Rule::exists("drinks", "id")],
            "drinks.*"=> ["integer", "distinct", Rule::exists("drinks", "id")],
        ];
    }
}
