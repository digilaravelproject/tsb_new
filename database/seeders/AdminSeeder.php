<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@thesecretboutique.in'],
            [
                'name' => 'Super Admin',
                'username' => 'admin',
                'mobile' => '9876543210',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
