<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Specialization;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $pairs = [
            'General Practice' => ['Dr. Anna Weber', 'Dr. Michael Roth'],
            'Cardiology'       => ['Dr. Felix Brandt'],
            'Dermatology'      => ['Dr. Sara Kaya'],
            'Neurology'        => ['Dr. Jonas Meyer'],
            'Pediatrics'       => ['Dr. Lina Schröder'],
            'Orthopedics'      => ['Dr. Peter Neumann'],
        ];

        foreach ($pairs as $specName => $doctors) {
            $spec = Specialization::where('name', $specName)->first();
            if (! $spec) {
                continue;
            }
            foreach ($doctors as $name) {
                Doctor::firstOrCreate([
                    'name'               => $name,
                    'specialization_id'  => $spec->id,
                ]);
            }
        }
    }
}
