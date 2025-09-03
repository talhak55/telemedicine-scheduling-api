<?php

use App\Models\Doctor;
use App\Models\Specialization;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('GET /api/doctors returns paginated list with meta', function () {
    $spec = Specialization::create(['name' => 'GP']);
    Doctor::create(['name' => 'Dr. A', 'specialization_id' => $spec->id]);
    Doctor::create(['name' => 'Dr. B', 'specialization_id' => $spec->id]);

    $res = $this->getJson('/api/doctors?per_page=1');

    $res->assertOk()
        ->assertJsonStructure([
            'result' => [ ['id','name','specialization_id'] ],
        ]);
});

it('GET /api/doctors filters by search and specialization_id', function () {
    $cardio = Specialization::create(['name' => 'Cardiology']);
    $derma  = Specialization::create(['name' => 'Dermatology']);

    $doc1 = Doctor::create(['name' => 'Dr. Alice', 'specialization_id' => $cardio->id]);
    $doc2 = Doctor::create(['name' => 'Dr. Bob',   'specialization_id' => $derma->id]);

    // search=Alice
    $this->getJson('/api/doctors?search=Alice')
        ->assertOk()
        ->assertJsonCount(1, 'result')
        ->assertJsonPath('result.0.id', $doc1->id);

    // specialization_id=derma
    $this->getJson('/api/doctors?specialization_id='.$derma->id)
        ->assertOk()
        ->assertJsonCount(1, 'result')
        ->assertJsonPath('result.0.id', $doc2->id);
});
