<?php

namespace App\Services;

use App\Models\Doctor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class DoctorService
{
    public function list(?string $search = null, ?string $specializationId = null, int $perPage = 50): LengthAwarePaginator
    {
        return Doctor::query()
            ->when($specializationId, fn(Builder $q) => $q->where('specialization_id', $specializationId))
            ->when($search, fn(Builder $q, string $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhereHas('specialization', fn(Builder $b) => $b->where('name', 'like', "%{$s}%"))
            )
            ->with('specialization:id,name')
            ->orderBy('name')
            ->paginate($perPage);
    }

}
