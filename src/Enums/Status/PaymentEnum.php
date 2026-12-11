<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Status;

/**
 * One of:
 *
 * - `pending_customer_approval`: we're waiting for the customer to approve this payment
 * - `pending_submission`: the payment has been created, but not yet submitted to the banks
 * - `submitted`: the payment has been submitted to the banks
 * - `confirmed`: the payment has been confirmed as collected
 * - `paid_out`: the payment has been included in a [payout](https://docs.gocardless.com/docs/api-reference/payout)
 * - `cancelled`: the payment has been cancelled
 * - `customer_approval_denied`: the customer has denied approval for the payment. You should contact the customer directly
 * - `failed`: the payment failed to be processed. Note that payments can fail after being confirmed if the failure message is sent late by the banks.
 * - `charged_back`: the payment has been charged back
 *
 * Used by:
 * - payment_status
 */
enum PaymentEnum: string
{
    case Cancelled = 'cancelled';
    case ChargedBack = 'charged_back';
    case Confirmed = 'confirmed';
    case CustomerApprovalDenied = 'customer_approval_denied';
    case Failed = 'failed';
    case PaidOut = 'paid_out';
    case PendingCustomerApproval = 'pending_customer_approval';
    case PendingSubmission = 'pending_submission';
    case Submitted = 'submitted';
}
