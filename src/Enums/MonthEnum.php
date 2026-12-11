<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Name of the month on which to charge a customer. Must be lowercase. Only applies
 * when the interval_unit is `yearly`.
 *
 * Used by:
 * - subscription_month
 */
enum MonthEnum: string
{
    case April = 'april';
    case August = 'august';
    case December = 'december';
    case February = 'february';
    case January = 'january';
    case July = 'july';
    case June = 'june';
    case March = 'march';
    case May = 'may';
    case November = 'november';
    case October = 'october';
    case September = 'september';
}
