<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Status;

/**
 * One of:
 *
 * - `pending`: the payout has been created, but not yet sent to your bank or it is in the process of being exchanged through our FX provider.
 * - `paid`: the payout has been sent to the your bank. FX payouts will become `paid` after we emit the `fx_rate_confirmed` webhook.
 * - `bounced`: the payout bounced when sent, the payout can be retried.
 *
 * Used by:
 * - payout_status
 */
enum PayoutEnum: string
{
    case Bounced = 'bounced';
    case Paid = 'paid';
    case Pending = 'pending';
}
