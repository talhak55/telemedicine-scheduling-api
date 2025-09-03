<?php

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;

uses(TestCase::class, RefreshDatabase::class)->in('Feature', 'Unit');

beforeEach(function () {
    $this->withoutMiddleware(ThrottleRequests::class);
});
