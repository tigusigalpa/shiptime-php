<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Enums;

enum PackageType: string
{
    case PACKAGE = 'PACKAGE';
    case LETTER = 'LETTER';
    case PAK = 'PAK';
    case MY_ENVELOPE = 'MY_ENVELOPE';
    case PALLET = 'PALLET';
}
