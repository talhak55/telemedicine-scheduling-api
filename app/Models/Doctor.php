<?php

namespace App\Models;

use App\Trait\UUID;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    use HasFactory, UUID;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'specialization_id',
    ];

    public function specialization(): BelongsTo
    {
        return $this->belongsTo(Specialization::class);
    }

    public function timeSlots(): HasMany
    {
        return $this->hasMany(TimeSlot::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Einfache Suche nach Name (und optional Fachgebiet-Name via Join).
     *
     * usage: Doctor::search('Mehmet')->get();
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $q = trim($term);
        return $query
            ->where('name', 'like', "%{$q}%")
            ->orWhereHas('specialization', fn (Builder $b) =>
            $b->where('name', 'like', "%{$q}%")
            );
    }
}
