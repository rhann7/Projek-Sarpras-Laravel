<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => '0000000001@sarprastb.com',
            'password' => Hash::make('12345678'),
            'role'     => 'admin',
            'origin'   => ''
        ]);
        
        User::create([
            'name'     => 'Rai Handitya Musopan',
            'email'    => '0088365614@sarprastb.com',
            'password' => Hash::make('12345678'),
            'role'     => 'user',
            'origin'   => 'XI RPL 4'
        ]);

        Location::create([
            'name'     => 'Ruang Sarana Prasaran',
        ]);
        
        Category::create([
            'name'     => 'Elektronik',
        ]);
    }
}
