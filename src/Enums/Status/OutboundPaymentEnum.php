<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Status;

/**
 * One of:
 *
 * - `verifying`: The payment has been [created](https://docs.gocardless.com/docs/api-reference/outbound-payment#create-an-outbound-payment) and the verification process has begun.
 * - `pending_approval`: The payment is awaiting [approval](https://docs.gocardless.com/docs/api-reference/outbound-payment#approve-an-outbound-payment).
 * - `scheduled`: The payment has passed verification & [approval](https://docs.gocardless.com/docs/api-reference/outbound-payment#approve-an-outbound-payment), but processing has not yet begun.
 * - `executing`: The execution date has arrived and the payment has been placed in queue for processing.
 * - `executed`: The payment has been accepted by the scheme and is now on its way to the recipient.
 * - `cancelled`: The payment has been [cancelled](https://docs.gocardless.com/docs/api-reference/outbound-payment#cancel-an-outbound-payment) or was not [approved](https://docs.gocardless.com/docs/api-reference/outbound-payment#approve-an-outbound-payment) on time.
 * - `failed`: The payment was not sent, usually due to an error while or after executing.
 *
 * Used by:
 * - outbound_payment_status
 */
enum OutboundPaymentEnum: string
{
    case Cancelled = 'cancelled';
    case Executed = 'executed';
    case Executing = 'executing';
    case Failed = 'failed';
    case PendingApproval = 'pending_approval';
    case Scheduled = 'scheduled';
    case Verifying = 'verifying';
}
