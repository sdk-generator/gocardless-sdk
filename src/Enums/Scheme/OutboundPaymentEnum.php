<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Scheme;

/**
 * Bank payment scheme to process the outbound payment. Currently only "faster_payments" (GBP) is supported.
 *
 * Used by:
 * - outbound_payment_scheme
 */
enum OutboundPaymentEnum: string
{
    case Bacs = 'bacs';
    case FasterPayments = 'faster_payments';
}
