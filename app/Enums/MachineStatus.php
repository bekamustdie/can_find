<?php

namespace App\Enums;

enum MachineStatus: string
{
    case Unconfirmed = 'unconfirmed';
    case Active = 'active';
    case Removed = 'removed';
}
