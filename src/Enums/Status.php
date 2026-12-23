<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum Status: string
{
    case Completed = 'completed';
    case Pending = 'pending';
}
