<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Enums;

enum ReasonForExport: string
{
    case COMMERCIAL = 'COMMERCIAL';
    case GIFT = 'GIFT';
    case SAMPLE = 'SAMPLE';
    case PERSONAL = 'PERSONAL';
    case RETURN_AND_REPAIR = 'RETURN_AND_REPAIR';
}
