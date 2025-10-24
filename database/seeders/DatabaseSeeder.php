<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@flights.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Customer User
        \App\Models\User::create([
            'name' => 'Customer',
            'email' => 'customer@flights.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // Create Sample Flights
        $flights = [
            [
                'airline' => 'Garuda Indonesia',
                'origin' => 'Jakarta',
                'destination' => 'Bali',
                'departure_time' => now()->addDays(1)->setTime(8, 0),
                'arrival_time' => now()->addDays(1)->setTime(10, 0),
                'price' => 1500000,
                'available_seats' => 100,
            ],
            [
                'airline' => 'Lion Air',
                'origin' => 'Surabaya',
                'destination' => 'Jakarta',
                'departure_time' => now()->addDays(2)->setTime(14, 30),
                'arrival_time' => now()->addDays(2)->setTime(15, 30),
                'price' => 800000,
                'available_seats' => 150,
            ],
            [
                'airline' => 'AirAsia',
                'origin' => 'Medan',
                'destination' => 'Singapore',
                'departure_time' => now()->addDays(3)->setTime(9, 15),
                'arrival_time' => now()->addDays(3)->setTime(12, 15),
                'price' => 2500000,
                'available_seats' => 200,
            ],
            [
                'airline' => 'Citilink',
                'origin' => 'Jakarta',
                'destination' => 'Yogyakarta',
                'departure_time' => now()->addDays(1)->setTime(11, 0),
                'arrival_time' => now()->addDays(1)->setTime(12, 15),
                'price' => 700000,
                'available_seats' => 120,
            ],
            [
                'airline' => 'Batik Air',
                'origin' => 'Bali',
                'destination' => 'Lombok',
                'departure_time' => now()->addDays(4)->setTime(16, 45),
                'arrival_time' => now()->addDays(4)->setTime(17, 30),
                'price' => 500000,
                'available_seats' => 80,
            ],
            [
                'airline' => 'Singapore Airlines',
                'origin' => 'Jakarta',
                'destination' => 'Singapore',
                'departure_time' => now()->addDays(5)->setTime(13, 20),
                'arrival_time' => now()->addDays(5)->setTime(16, 20),
                'price' => 3000000,
                'available_seats' => 180,
            ],
        ];

        foreach ($flights as $flight) {
            \App\Models\Flight::create($flight);
        }
    }
}