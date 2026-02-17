<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Enums;

enum ShipmentStatus: string
{
    case PENDING = 'PENDING';
    case MANIFESTED = 'MANIFESTED';
    case IN_TRANSIT = 'IN_TRANSIT';
    case DELIVERED = 'DELIVERED';
    case REFUND_REQUESTED = 'REFUND_REQUESTED';
    case CANCELLED = 'CANCELLED';
    case EXCEPTION = 'EXCEPTION';
}
