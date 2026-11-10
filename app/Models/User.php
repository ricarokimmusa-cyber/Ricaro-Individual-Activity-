<?php

namespace App\Models;

use App\Permissions\V1\Abilities;
use App\Models\BoardingHouse;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Laravel\Sanctum\HasApiTokens;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        if ($this->is_manager) {
            return [
                'abilities' => [
                    Abilities::MANAGE_BOARDING_HOUSES,
                    Abilities::UPDATE_BOARDING_HOUSES,
                    Abilities::DELETE_BOARDING_HOUSES,
                ],
            ];
        }

        return [
            'abilities' => [
                Abilities::UPDATE_BOARDING_HOUSES,
            ],
        ];
    }

    public function boardingHouses(): HasMany
    {
        return $this->hasMany(BoardingHouse::class);
    }

    public function scopeFilter($query, array $filters)
    {
        if (isset($filters['id'])) {
            $query->where('id', $filters['id']);
        }

        if (isset($filters['name'])) {
            $query->where('name', 'LIKE', '%' . $filters['name'] . '%');
        }

        return $query;
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_manager' => 'boolean',
        ];
    }
}
