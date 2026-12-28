<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum BlockReferenceType: string
{
    case Customer = 'customer';
    case Mandate = 'mandate';
}
