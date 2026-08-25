<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
     public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'abc@admin.com', 
            'password' => Hash::make('admin@123'), // Put your password here
            'is_admin' => true,
        ]);
    }
}