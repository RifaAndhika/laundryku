<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'name' => 'John Doe',
            'phone' => '089423234234',
            'address' => 'Jl. Raya No. 123, Jakarta',
        ]);
        Customer::create([
            'name' => 'Jane Smith',
            'phone' => '089423234123',
            'address' => 'Jl. Sudirman No. 456, Jakarta',
        ]);
        Customer::create([
            'name' => 'Alice Johnson',
            'phone' => '089423234543',
            'address' => 'Jl. Thamrin No. 789, Jakarta',
        ]);
    }
}
