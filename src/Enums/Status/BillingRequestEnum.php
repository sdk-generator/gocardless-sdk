<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Status;

/**
 * One of:
 *
 * - `pending`: the billing request is pending and can be used
 * - `ready_to_fulfil`: the billing request is ready to fulfil
 * - `fulfilling`: the billing request is currently undergoing fulfilment
 * - `fulfilled`: the billing request has been fulfilled and a payment created
 * - `cancelled`: the billing request has been cancelled and cannot be used
 *
 * Used by:
 * - billing_request_status
 */
enum BillingRequestEnum: string
{
    case Cancelled = 'cancelled';
    case Fulfilled = 'fulfilled';
    case Fulfilling = 'fulfilling';
    case Pending = 'pending';
    case ReadyToFulfil = 'ready_to_fulfil';
}
