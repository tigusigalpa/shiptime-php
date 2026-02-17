<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Enums;

enum PickupStatus: string
{
    case SCHEDULED = 'SCHEDULED';
    case MANIFESTED = 'MANIFESTED';
    case FAILED = 'FAILED';
    case CANCELLED = 'CANCELLED';
}
