<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\TimeSlot;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class TimeSlotSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = Doctor::all();
        if ($doctors->isEmpty()) {
            return;
        }

        $today = CarbonImmutable::today('UTC');

        foreach ($doctors as $doctor) {
            for ($d = 0; $d < 14; $d++) {
                $date = $today->addDays($d);

                // Vormittag 09:00–12:00
                $this->createHalfHourSlots($doctor->id, $date->setTime(9, 0), $date->setTime(12, 0));

                // Nachmittag 13:00–16:00
                $this->createHalfHourSlots($doctor->id, $date->setTime(13, 0), $date->setTime(16, 0));
            }
        }
    }

    private function createHalfHourSlots(string $doctorId, CarbonImmutable $start, CarbonImmutable $end): void
    {
        $cursor = $start;
        while ($cursor->lt($end)) {
            $slotStart = $cursor;
            $slotEnd   = $cursor->addMinutes(30);

            TimeSlot::firstOrCreate([
                'doctor_id'  => $doctorId,
                'start_time' => $slotStart, // UTC
                'end_time'   => $slotEnd,   // UTC
            ], [
                'is_available' => true,
            ]);

            $cursor = $slotEnd;
        }
    }
}
