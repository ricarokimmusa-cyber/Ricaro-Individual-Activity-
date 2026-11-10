<?php

namespace App\Http\Filters\V1;

use App\Models\User;

class BoardingHouseFilter extends QueryFilter
{
    /**
     * Allowed columns for sorting.
     */
    protected array $sortable = [
        'id' => 'id',
        'name' => 'name',
        'address' => 'address',
        'contactNumber' => 'contact_number',
        'createdAt' => 'created_at',
    ];

    /**
     * Filter boarding houses by name.
     */
    protected function name(string $value): void
    {
        $this->builder->where('name', 'LIKE', "%{$value}%");
    }

    /**
     * Filter boarding houses by address.
     */
    protected function address(string $value): void
    {
        $this->builder->where('address', 'LIKE', "%{$value}%");
    }

    /**
     * Filter boarding houses by contact number.
     */
    protected function contactNumber(string $value): void
    {
        $this->builder->where('contact_number', $value);
    }

    /**
     * Filter boarding houses by owner ID or name.
     */
    protected function user(array $value): void
    {
        $userIds = User::filter($value)
            ->select('id')
            ->pluck('id');

        $this->builder->whereIn('user_id', $userIds);
    }
}
