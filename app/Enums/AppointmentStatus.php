<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case BOOKED = 'booked';
    case CONFIRMED = 'confirmed';
    case IN_PROGRESS = 'in_progress';
    case CANCELLED = 'cancelled';
}
