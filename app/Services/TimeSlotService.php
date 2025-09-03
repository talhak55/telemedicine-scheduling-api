<?php

namespace App\Services;

use App\Models\TimeSlot;
use Illuminate\Support\Collection;

class TimeSlotService
{
    /**
     * @param string      $doctorId  UUID des Arztes (required)
     * @param string|null $date      YYYY-MM-DD (optional)
     * @param bool        $onlyAvailable
     * @return Collection<int, TimeSlot>
     */
    public function list(string $doctorId, ?string $date = null, bool $onlyAvailable = true): \Illuminate\Support\Collection
    {
        $q = TimeSlot::query()
            ->where('doctor_id', $doctorId)
            ->when($date, fn($qq) => $qq->whereDate('start_time', $date))
            ->when($onlyAvailable, fn($qq) => $qq->where('is_available', true))
            ->orderBy('start_time');

        return $q->get();
    }
}
