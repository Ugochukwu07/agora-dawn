<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case Shipped = 'shipped';
    case Delivered = 'delivered';
}
