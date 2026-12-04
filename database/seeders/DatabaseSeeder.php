<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            SettingSeeder::class,
            CatalogSeeder::class,
            CmsSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'customer@thesecretboutique.in'],
            [
                'name' => 'Rhea Kapoor',
                'phone' => '9876543210',
                'password' => Hash::make('password123'),
                'default_shipping_address' => [
                    'firstname' => 'Rhea',
                    'lastname' => 'Kapoor',
                    'mobile' => '9876543210',
                    'email' => 'customer@thesecretboutique.in',
                    'address' => '14 Pali Hill, Bandra West',
                    'city' => 'Mumbai',
                    'state' => 'Maharashtra',
                    'zip' => '400050',
                    'country' => 'India',
                ],
            ]
        );
    }
}
