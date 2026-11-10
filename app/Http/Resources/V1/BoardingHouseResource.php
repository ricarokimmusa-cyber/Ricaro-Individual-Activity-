<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BoardingHouseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'boarding-house',
            'id' => $this->id,

            'attributes' => [
                'name' => $this->name,
                'address' => $this->address,
                'contactNumber' => $this->contact_number,

                'description' => $this->when(
                    ! $request->routeIs('boarding-houses.index'),
                    $this->description
                ),

                'user' => [
                    'id' => $this->user?->id,
                    'name' => $this->user?->name,
                ],

                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
        ];
    }
}
