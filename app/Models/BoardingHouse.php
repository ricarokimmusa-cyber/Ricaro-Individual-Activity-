<?php

namespace App\Models;

use App\Permissions\V1\Abilities;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Gate;

class BoardingHouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'address',
        'contact_number',
        'description',
    ];

    /**
     * Get the owner of the boarding house.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Determine if the user can manage boarding houses.
     */
    public function canManage(): bool
    {
        return Gate::allows(Abilities::MANAGE_BOARDING_HOUSES);
    }
}
