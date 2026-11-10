<?php

namespace App\Http\Requests\Api\V1;

class UpdateBoardingHouseRequest extends BaseBoardingHouseRequest
{
    /**
     * Get the validation rules for updating a boarding house.
     */
    public function rules(): array
    {
        return [
    'name' => 'sometimes|required|string|max:255',
    'address' => 'sometimes|required|string',
    'contact_number' => 'sometimes|nullable|string|max:20',
    'description' => 'sometimes|nullable|string',
    'user_id' => 'prohibited',
];
    }
}
