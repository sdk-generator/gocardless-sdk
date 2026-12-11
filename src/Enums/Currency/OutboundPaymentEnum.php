<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Currency;

/**
 * [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217#Active_codes) currency. Currently only "GBP" is supported.
 *
 * Used by:
 * - outbound_payment_currency
 * - payment_account_transaction_currency
 */
enum OutboundPaymentEnum: string
{
    case GBP = 'GBP';
}
