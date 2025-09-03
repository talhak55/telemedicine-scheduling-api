<?php

namespace Database\Seeders;

use App\Models\Specialization;
use Illuminate\Database\Seeder;

class SpecializationSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'General Practice',
            'Cardiology',
            'Dermatology',
            'Neurology',
            'Pediatrics',
            'Orthopedics',
        ];

        foreach ($names as $name) {
            Specialization::firstOrCreate(['name' => $name]);
        }
    }
}
