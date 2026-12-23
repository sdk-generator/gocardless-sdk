<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum MandatePeriod: string
{
    case Day = 'day';
    case Flexible = 'flexible';
    case Month = 'month';
    case Week = 'week';
    case Year = 'year';
}
