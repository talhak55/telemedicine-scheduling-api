<?php

namespace App\Services;

use App\Models\Specialization;
use Illuminate\Support\Collection;

class SpecializationService
{
    /** @return Collection<int, Specialization> */
    public function list(): Collection
    {
        return Specialization::query()
            ->orderBy('name')
            ->get();
    }
}
