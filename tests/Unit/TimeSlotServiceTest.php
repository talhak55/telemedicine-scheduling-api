<?php

use App\Models\Doctor;
use App\Models\Specialization;
use App\Models\TimeSlot;
use App\Services\TimeSlotService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

it('lists only available timeslots for given doctor and date in order', function () {
    $spec = Specialization::create(['name' => 'GP']);
    $doc  = Doctor::create(['name' => 'Dr. Slots', 'specialization_id' => $spec->id]);

    $d1 = Carbon::now('UTC')->startOfDay()->addDay();      // morgen
    $d2 = Carbon::now('UTC')->startOfDay()->addDays(2);    // übermorgen

    // morgen: 09:00 (frei), 09:30 (belegt), 10:00 (frei)
    TimeSlot::create(['doctor_id'=>$doc->id,'start_time'=>$d1->copy()->setTime(9,0),'end_time'=>$d1->copy()->setTime(9,30),'is_available'=>true]);
    TimeSlot::create(['doctor_id'=>$doc->id,'start_time'=>$d1->copy()->setTime(9,30),'end_time'=>$d1->copy()->setTime(10,0),'is_available'=>false]);
    TimeSlot::create(['doctor_id'=>$doc->id,'start_time'=>$d1->copy()->setTime(10,0),'end_time'=>$d1->copy()->setTime(10,30),'is_available'=>true]);

    // anderer Tag (soll nicht erscheinen)
    TimeSlot::create(['doctor_id'=>$doc->id,'start_time'=>$d2->copy()->setTime(9,0),'end_time'=>$d2->copy()->setTime(9,30),'is_available'=>true]);

    /** @var TimeSlotService $svc */
    $svc = app(TimeSlotService::class);

    $res = $svc->list(doctorId: $doc->id, date: $d1->toDateString(), onlyAvailable: true);

    expect($res)->toHaveCount(2)
        ->and($res->values()->map->start_time->map->format('H:i')->all())
        ->toBe(['09:00', '10:00']); // chronologisch, 09:30 (belegt) fehlt
});
