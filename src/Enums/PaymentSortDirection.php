<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum PaymentSortDirection: string
{
    case Asc = 'asc';
    case Desc = 'desc';
}
