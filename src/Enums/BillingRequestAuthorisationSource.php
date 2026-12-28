<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum BillingRequestAuthorisationSource: string
{
    case Paper = 'paper';
    case Telephone = 'telephone';
    case Web = 'web';
}
