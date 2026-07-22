<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            [
                'vin'                      => 'VF1RFD00X56789001',
                'brand'                    => 'Toyota',
                'model'                    => 'Hilux',
                'year'                     => 2022,
                'plate'                    => 'AB-123-CD',
                'mileage'                  => 87450,
                'status'                   => 'en_mission',
                'driver_name'              => 'Jean Dupont',
                'fuel_consumption'         => 8.2,
                'blockchain_hash'          => '0x8a3f2e4b1c9d7a6f5e2b3c4d5e6f7a8b9c0d1e2f',
                'insurance_expiry'         => now()->addDays(45),
                'technical_control_expiry' => now()->addDays(120),
                'last_maintenance'         => now()->subDays(30),
            ],
            [
                'vin'                      => 'VF1RFD00X56789002',
                'brand'                    => 'Renault',
                'model'                    => 'Master',
                'year'                     => 2021,
                'plate'                    => 'EF-456-GH',
                'mileage'                  => 124300,
                'status'                   => 'disponible',
                'driver_name'              => null,
                'fuel_consumption'         => 9.5,
                'blockchain_hash'          => '0x3b1a9c8d7e6f5a4b3c2d1e0f9a8b7c6d5e4f3a2b',
                'insurance_expiry'         => now()->addDays(200),
                'technical_control_expiry' => now()->addDays(20),
                'last_maintenance'         => now()->subDays(90),
            ],
            [
                'vin'                      => 'VF1RFD00X56789003',
                'brand'                    => 'Peugeot',
                'model'                    => 'Partner',
                'year'                     => 2020,
                'plate'                    => 'IJ-789-KL',
                'mileage'                  => 203100,
                'status'                   => 'maintenance',
                'driver_name'              => 'Marie Curie',
                'fuel_consumption'         => 7.8,
                'blockchain_hash'          => '0xc4d5e6f7a8b9c0d1e2f3a4b5c6d7e8f9a0b1c2d3',
                'insurance_expiry'         => now()->addDays(15),
                'technical_control_expiry' => now()->addDays(180),
                'last_maintenance'         => now()->subDays(5),
            ],
            [
                'vin'                      => 'VF1RFD00X56789004',
                'brand'                    => 'Ford',
                'model'                    => 'Transit',
                'year'                     => 2023,
                'plate'                    => 'MN-012-OP',
                'mileage'                  => 34200,
                'status'                   => 'en_mission',
                'driver_name'              => 'Paul Martin',
                'fuel_consumption'         => 10.1,
                'blockchain_hash'          => '0xd1e2f3a4b5c6d7e8f9a0b1c2d3e4f5a6b7c8d9e0',
                'insurance_expiry'         => now()->addDays(300),
                'technical_control_expiry' => now()->addDays(365),
                'last_maintenance'         => now()->subDays(60),
            ],
            [
                'vin'                      => 'VF1RFD00X56789005',
                'brand'                    => 'Mercedes',
                'model'                    => 'Sprinter',
                'year'                     => 2019,
                'plate'                    => 'QR-345-ST',
                'mileage'                  => 312000,
                'status'                   => 'en_panne',
                'driver_name'              => 'Sophie Bernard',
                'fuel_consumption'         => 11.3,
                'blockchain_hash'          => null,
                'insurance_expiry'         => now()->addDays(90),
                'technical_control_expiry' => now()->subDays(10),
                'last_maintenance'         => now()->subDays(180),
            ],
            [
                'vin'                      => 'VF1RFD00X56789006',
                'brand'                    => 'Volkswagen',
                'model'                    => 'Crafter',
                'year'                     => 2022,
                'plate'                    => 'UV-678-WX',
                'mileage'                  => 67800,
                'status'                   => 'disponible',
                'driver_name'              => null,
                'fuel_consumption'         => 8.9,
                'blockchain_hash'          => '0xe5f6a7b8c9d0e1f2a3b4c5d6e7f8a9b0c1d2e3f4',
                'insurance_expiry'         => now()->addDays(150),
                'technical_control_expiry' => now()->addDays(200),
                'last_maintenance'         => now()->subDays(45),
            ],
        ];

        foreach ($vehicles as $v) {
            Vehicle::create($v);
        }
    }
}
