<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $admin = new User([
        'name'     => 'Admin',
        'email'    => 'admin@example.com',
        'password' => 'password123',
    ]);
    $admin->role = 'admin';
    $admin->save();
    }
}
