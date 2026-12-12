<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@salon.test'],
            ['name' => 'Salon Admin', 'password' => Hash::make('password')]
        );

        $services = [
            ['Haircut',            250, 30],
            ['Hair Color',        1200, 120],
            ['Rebond',            2500, 180],
            ['Manicure',           200, 45],
            ['Pedicure',           250, 45],
            ['Hot Oil Treatment',  350, 40],
        ];

        foreach ($services as [$name, $price, $minutes]) {
            Service::firstOrCreate(
                ['name' => $name],
                ['price' => $price, 'duration_minutes' => $minutes]
            );
        }

        Client::firstOrCreate(
            ['phone' => '09171234567'],
            ['name' => 'Maria Santos', 'email' => 'maria@example.com', 'address' => 'Quezon City']
        );
    }
}
