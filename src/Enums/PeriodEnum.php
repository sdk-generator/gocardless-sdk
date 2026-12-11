<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The repeating period for this mandate
 *
 * Used by:
 * - billing_request_mandate_request_constraints.Periodic_limitsItem.Period
 * - mandate_period
 */
enum PeriodEnum: string
{
    case Day = 'day';
    case Flexible = 'flexible';
    case Month = 'month';
    case Week = 'week';
    case Year = 'year';
}
