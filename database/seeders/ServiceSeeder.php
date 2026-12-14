<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::create([
            'name' => 'Cuci + Kering + Setrika',
            'price' => 7000,
        ]);
        Service::create([
            'name' => 'Cuci + Kering + Lipat (tanpa setrika)',
            'price' => 5000,
        ]);
        Service::create([
            'name' => 'Setrika Saja',
            'price' => 5.000,
        ]);

    }
}
