<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['name' => 'University Clinic', 'prefix' => 'CLN'],
            ['name' => 'Bank Simulation', 'prefix' => 'BNK'],
            ['name' => 'Student Registration', 'prefix' => 'REG'],
            ['name' => 'ID Card Collection', 'prefix' => 'IDC'],
            ['name' => 'Fee Payment Inquiry', 'prefix' => 'FEE'],
            ['name' => 'IT Support', 'prefix' => 'ITS'],
        ];

        foreach ($services as $service) {
            \App\Models\Service::updateOrCreate(['prefix' => $service['prefix']], $service);
        }
    }
}
