<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseBoardingHouseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the JSON API attributes.
     */
    public function attributes(): array
    {
        return $this->input('data.attributes', []);
    }

    /**
     * Use JSON API attributes as validation data.
     */
    public function validationData(): array
    {
        return $this->attributes();
    }
}
