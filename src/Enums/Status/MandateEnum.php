<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Status;

/**
 * One of:
 *
 * - `pending_customer_approval`: the mandate has not yet been signed by the second customer
 * - `pending_submission`: the mandate has not yet been submitted to the customer's bank
 * - `submitted`: the mandate has been submitted to the customer's bank but has not been processed yet
 * - `active`: the mandate has been successfully set up by the customer's bank
 * - `suspended_by_payer`: the mandate has been suspended by payer
 * - `failed`: the mandate could not be created
 * - `cancelled`: the mandate has been cancelled
 * - `expired`: the mandate has expired due to dormancy
 * - `consumed`: the mandate has been consumed and cannot be reused (note that this only applies to schemes that are per-payment authorised)
 * - `blocked`: the mandate has been blocked and payments cannot be created
 *
 * Used by:
 * - mandate_status
 */
enum MandateEnum: string
{
    case Active = 'active';
    case Blocked = 'blocked';
    case Cancelled = 'cancelled';
    case Consumed = 'consumed';
    case Expired = 'expired';
    case Failed = 'failed';
    case PendingCustomerApproval = 'pending_customer_approval';
    case PendingSubmission = 'pending_submission';
    case Submitted = 'submitted';
    case SuspendedByPayer = 'suspended_by_payer';
}
