<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The alignment of the payment period.
 *
 * Used by:
 * - mandate_consent_parameters.Period_alignment
 */
enum PeriodAlignmentEnum: string
{
    case Calendar = 'calendar';
    case Consent = 'consent';
    case CreationDate = 'creation_date';
}
