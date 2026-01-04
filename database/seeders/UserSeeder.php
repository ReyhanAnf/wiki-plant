<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Super Admin (Main) - for convenience
        User::create([
            'name' => 'Reyhan Admin',
            'email' => '19240133@bsi.ac.id',
            'email_verified_at' => now(),
            'password' => Hash::make('123123123'),
            'is_admin' => true,
            'remember_token' => Str::random(10),
            'avatar' => 'build/images/users/avatar-1.jpg',
        ]);

        // 2 & 3. Other Super Admins
        User::create([
            'name' => 'Ramadhani Admin',
            'email' => '19240134@bsi.ac.id',
            'email_verified_at' => now(),
            'password' => Hash::make('123123123'),
            'is_admin' => true,
            'remember_token' => Str::random(10),
            'avatar' => 'build/images/users/avatar-2.jpg',
        ]);

        User::create([
            'name' => 'Nabilah Admin',
            'email' => '19240135@bsi.ac.id',
            'email_verified_at' => now(),
            'password' => Hash::make('123123123'),
            'is_admin' => true,
            'remember_token' => Str::random(10),
            'avatar' => 'build/images/users/avatar-3.jpg',
        ]);

        // 3 Farmers (Petani)
        User::create([
            'name' => 'Reyhan Farmer',
            'email' => '19240136@bsi.ac.id',
            'email_verified_at' => now(),
            'password' => Hash::make('123123123'),
            'is_admin' => false,
            'remember_token' => Str::random(10),
            'avatar' => 'build/images/users/avatar-4.jpg',
        ]);

        User::create([
            'name' => 'Ramadhani Farmer',
            'email' => '19240137@bsi.ac.id',
            'email_verified_at' => now(),
            'password' => Hash::make('123123123'),
            'is_admin' => false,
            'remember_token' => Str::random(10),
            'avatar' => 'build/images/users/avatar-5.jpg',
        ]);

        User::create([
            'name' => 'Nabilah Farmer',
            'email' => '19240138@bsi.ac.id',
            'email_verified_at' => now(),
            'password' => Hash::make('123123123'),
            'is_admin' => false,
            'remember_token' => Str::random(10),
            'avatar' => 'build/images/users/avatar-6.jpg',
        ]);

        $this->command->info('Created 3 Admins and 3 Farmers.');
    }
}
