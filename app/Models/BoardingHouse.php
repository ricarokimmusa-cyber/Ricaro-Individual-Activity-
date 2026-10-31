<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BoardingHouse extends Model
{
    protected $fillable = [
        'name',
        'address',
        'contact_number',
        'description',
    ];
}