<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum PaymentPsuInteractionType: string
{
    case InSession = 'in_session';
    case OffSession = 'off_session';
}
