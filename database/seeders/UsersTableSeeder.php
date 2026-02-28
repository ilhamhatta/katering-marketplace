<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //admin seeder
        User::create([
            'name' => 'M Ilham Hatta',
            'email' => 'admin-katering@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('Admin070301@'),
            'role' => 'admin'
        ]);

        // Merchant Seeder
        $users = [
            [
                'name' => 'Sederhana',
                'email' => 'merchant-katering@example.com',
                'password' => 'Merchant1@',
            ],
            [
                'name' => 'Toko Acekuy',
                'email' => 'ace070301@gmail.com',
                'password' => 'Ace070301@',
            ],
            [
                'name' => 'IAM Food',
                'email' => 'milhamhat@gmail.com',
                'password' => 'Ace070301@',
            ]
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'email_verified_at' => now(),
                'password' => Hash::make($userData['password']),
                'role' => 'merchant',
            ]);

            // Buat profile default untuk setiap user yang dibuat
            Profile::create([
                'user_id' => $user->id,
                'catering_name' => '',
                'catering_description' => '',
                'catering_address' => '',
                'phone_number' => '',
                'photo_url' => '',
            ]);
        }

        // Customer Seeder
        User::create([
            'name' => 'Keren Kuy',
            'email' => 'customer-katering@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('Customer1@'),
            'role' => 'customer',
        ]);

        User::create([
            'name' => 'M Ilham Hatta',
            'email' => 'baamwoles0@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('Ace070301@'),
            'role' => 'customer',
        ]);
    }
}
