<?php

namespace Database\Seeders;

use App\Models\BoardingHouse;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        BoardingHouse::factory(10)->create();

        User::where('id', 1)->update([
            'is_manager' => true,
        ]);
    }
}
