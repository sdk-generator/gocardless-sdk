<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums\Customers\Get;

enum QueryActionRequired: string
{
    case FalseModel = 'false';
    case TrueModel = 'true';
}
