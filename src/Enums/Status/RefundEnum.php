<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Status;

/**
 * One of:
 *
 * - `created`: the refund has been created
 * - `pending_submission`: the refund has been created, but not yet submitted to the banks
 * - `submitted`: the refund has been submitted to the banks
 * - `paid`:  the refund has been included in a [payout](https://docs.gocardless.com/docs/api-reference/payout)
 * - `cancelled`: the refund has been cancelled
 * - `bounced`: the refund has failed to be paid
 * - `funds_returned`: the refund has had its funds returned
 *
 * Used by:
 * - refund_status
 */
enum RefundEnum: string
{
    case Bounced = 'bounced';
    case Cancelled = 'cancelled';
    case Created = 'created';
    case FundsReturned = 'funds_returned';
    case Paid = 'paid';
    case PendingSubmission = 'pending_submission';
    case Submitted = 'submitted';
}
