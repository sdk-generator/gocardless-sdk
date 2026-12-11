<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Whether a payout contains merchant revenue or partner fees.
 *
 * Used by:
 * - payout_payout_type
 */
enum PayoutTypeEnum: string
{
    case Merchant = 'merchant';
    case Partner = 'partner';
}
