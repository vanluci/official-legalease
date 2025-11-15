<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@legalease.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create services
        $services = [
            ['name' => 'Affidavit', 'base_fee' => 500],
            ['name' => 'Special Power of Attorney', 'base_fee' => 1000],
            ['name' => 'Deed of Sale', 'base_fee' => 1500],
            ['name' => 'Contract Review', 'base_fee' => 2000],
            ['name' => 'Affidavit of Loss', 'base_fee' => 500],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}