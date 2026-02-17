<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Enums;

enum PickupLocation: string
{
    case FRONT_DOOR = 'FrontDoor';
    case OFFICE = 'Office';
    case LOBBY = 'Lobby';
    case MAIL_ROOM = 'MailRoom';
    case MAILBOX = 'Mailbox';
    case PARTS_DEPARTMENT = 'PartsDepartment';
    case PHARMACY = 'Pharmacy';
    case RECEIVING = 'Receiving';
    case RECEPTION = 'Reception';
    case SERVICE_COUNTER = 'ServiceCounter';
    case SIDE_DOOR = 'SideDoor';
    case BACK_DOOR = 'BackDoor';
    case BASEMENT = 'Basement';
    case GARAGE = 'Garage';
    case SHIPPING = 'Shipping';
    case KIOSK = 'Kiosk';
    case LOADING_DOCK = 'LoadingDock';
    case WAREHOUSE = 'Warehouse';
    case OTHER = 'Other';
}
