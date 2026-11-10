<?php

namespace App\Http\Requests\Api\V1;

class ReplaceBoardingHouseRequest extends BaseBoardingHouseRequest
{
    /**
     * Get the validation rules for replacing a boarding house.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'contact_number' => 'present|nullable|string|max:20',
            'description' => 'present|nullable|string',
        ];
    }
}
