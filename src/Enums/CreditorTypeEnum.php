<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The type of business of the creditor. Currently, `individual`, `company`, `charity`, `partnership`, and `trust` are supported.
 *
 * Used by:
 * - creditor_creditor_type
 */
enum CreditorTypeEnum: string
{
    case Charity = 'charity';
    case Company = 'company';
    case Individual = 'individual';
    case Partnership = 'partnership';
    case Trust = 'trust';
}
