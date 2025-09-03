<?php

namespace App\Models;

use App\Trait\UUID;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Specialization extends Model
{
    use HasFactory, UUID;

    protected $fillable = ['name'];

    public function doctors(): HasMany
    {
        return $this->hasMany(Doctor::class);
    }
}
