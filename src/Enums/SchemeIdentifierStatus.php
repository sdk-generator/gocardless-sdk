<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum SchemeIdentifierStatus: string
{
    case Active = 'active';
    case Pending = 'pending';
}
