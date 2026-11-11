<?php

namespace App\Enums;

enum ReportType: string
{
    case MachineMissing = 'machine_missing';
    case WrongLocation = 'wrong_location';
    case WrongPrice = 'wrong_price';
    case SoldOut = 'sold_out';
    case Other = 'other';
}
