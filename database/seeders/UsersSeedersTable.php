<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersSeedersTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'role' => 'admin',
            'name' => 'App Admin',
            'email' => 'app_admin@example.com',
            'password' => Hash::make('password123')
        ]);
        User::create([
            'role' => 'event_admin',
            'name' => 'Event Admin',
            'email' => 'event_admin@example.com',
            'password' => Hash::make('password123')
        ]);

        User::create([
            'role' => 'user',
            'name' => 'jamal',
            'email' => 'jamal@example.com',
            'password' => Hash::make('password123')
        ]);
        User::create([
            'role' => 'user',
            'name' => 'kamal',
            'email' => 'kamal@example.com',
            'password' => Hash::make('password123')
        ]);
        User::create([
            'role' => 'user',
            'name' => 'Aamal',
            'email' => 'aamal@example.com',
            'password' => Hash::make('password123')
        ]);
    }
}
    