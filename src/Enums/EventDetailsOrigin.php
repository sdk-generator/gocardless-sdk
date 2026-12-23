<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum EventDetailsOrigin: string
{
    case Api = 'api';
    case Bank = 'bank';
    case Customer = 'customer';
    case Gocardless = 'gocardless';
    case Payer = 'payer';
}
