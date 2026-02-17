<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Enums;

enum DutiesPaidBy: string
{
    case CONSIGNEE = 'CONSIGNEE';
    case SHIPPER = 'SHIPPER';
}
