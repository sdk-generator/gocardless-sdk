<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum PeriodAlignment: string
{
    case Calendar = 'calendar';
    case Consent = 'consent';
    case CreationDate = 'creation_date';
}
