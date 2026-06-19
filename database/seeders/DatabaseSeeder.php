<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Image;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = User::factory(20)->create()->each(function ($user) {

            Image::factory()->create([
                'imageable_id' => $user->id,
                'imageable_type' => User::class,
            ]);

        });
    }
}