<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'nopal@example.com'],
            [
                'name' => 'Nopal',
                'password' => Hash::make('password'),
            ]
        );

        $this->call([
            ProjectSeeder::class,
        ]);
    }
}