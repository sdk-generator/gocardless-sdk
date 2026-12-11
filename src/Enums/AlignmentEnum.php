<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The alignment of the period. Defaults to `creation_date` if not specified.
 *
 * `calendar` - the period follows fixed calendar boundaries, the same for every mandate:
 * `week` runs Monday to Sunday, `month` runs from the 1st to the last day of the calendar
 * month, and `year` runs from 1 January to 31 December. If the mandate starts partway
 * through a period, the limit for that first period is reduced proportionally to the days
 * remaining (e.g. a monthly limit starting on the 15th gives roughly half the limit for
 * that first month).
 *
 * `creation_date` - the period follows the mandate's own start date rather than the
 * calendar. For example, if the mandate starts on the 15th, each monthly period runs from
 * the 15th to the 14th of the following month. The first period is a full period, not
 * reduced proportionally.
 *
 * _Note:_ Has no effect when period is `flexible`.
 *
 * Used by:
 * - billing_request_mandate_request_constraints.Periodic_limitsItem.Alignment
 */
enum AlignmentEnum: string
{
    case Calendar = 'calendar';
    case CreationDate = 'creation_date';
}
