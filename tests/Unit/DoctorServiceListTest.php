<?php

use App\Models\Doctor;
use App\Models\Specialization;
use App\Services\DoctorService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeSpec(string $name): Specialization {
    return Specialization::create(['name' => $name]);
}

it('lists doctors ordered by name and paginates', function () {
    $spec = makeSpec('General Practice');

    Doctor::create(['name' => 'Dr. Zeta', 'specialization_id' => $spec->id]);
    Doctor::create(['name' => 'Dr. Alpha', 'specialization_id' => $spec->id]);
    Doctor::create(['name' => 'Dr. Beta',  'specialization_id' => $spec->id]);

    /** @var DoctorService $svc */
    $svc = app(DoctorService::class);

    $page = $svc->list(search: null, specializationId: null, perPage: 2);

    expect($page->total())->toBe(3)
        ->and(collect($page->items())->pluck('name')->all())
        ->toBe(['Dr. Alpha', 'Dr. Beta']); // alphabetisch sortiert
});

it('filters doctors by specialization_id', function () {
    $cardio = makeSpec('Cardiology');
    $derma  = makeSpec('Dermatology');

    Doctor::create(['name' => 'Dr. Heart', 'specialization_id' => $cardio->id]);
    Doctor::create(['name' => 'Dr. Skin',  'specialization_id' => $derma->id]);

    /** @var DoctorService $svc */
    $svc = app(DoctorService::class);

    $res = $svc->list(specializationId: $cardio->id, search: null, perPage: 50);

    expect($res->total())->toBe(1)
        ->and($res->items()[0]->name)->toBe('Dr. Heart');
});

it('searches by doctor name and specialization name', function () {
    $cardio = makeSpec('Cardiology');
    $derma  = makeSpec('Dermatology');

    Doctor::create(['name' => 'Dr. Alice',  'specialization_id' => $cardio->id]);
    Doctor::create(['name' => 'Dr. Bob',    'specialization_id' => $derma->id]);

    /** @var DoctorService $svc */
    $svc = app(DoctorService::class);

    // Suche nach Name
    $byName = $svc->list(search: 'Alice', perPage: 50);
    expect($byName->total())->toBe(1)
        ->and($byName->items()[0]->name)->toBe('Dr. Alice');

    // Suche nach Spezialisierungs-Name
    $bySpec = $svc->list(search: 'derma', perPage: 50);
    expect($bySpec->total())->toBe(1)
        ->and($bySpec->items()[0]->name)->toBe('Dr. Bob');
});
