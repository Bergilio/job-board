<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Administrator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if(User::where('email', 'admin@test.com')->exists()){
            $this->command->info('Admin user already exists.');
            return;
        }

        DB::transaction(function() {
            $user = User::create([
                'name' => 'Admin User',
                'username' => 'admin',
                'email' => 'admin@test.com',
                'password' => Hash::make('password'),
                'role' => 'Administrator',
                'contact' => '123456789',
                'created_at' => now(),
            ]);

            Administrator::create([
                'user_id' => $user->user_id,
            ]);

            $this->command->info('Admin user created successfully.');
        });
    }
}
