<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum ActionRequired: string
{
    case FalseModel = 'false';
    case TrueModel = 'true';
}
