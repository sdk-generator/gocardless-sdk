<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Currency;

/**
 * [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217#Active_codes) currency code. Currently "AUD", "CAD", "DKK", "EUR", "GBP", "NZD", "SEK" and "USD" are supported.
 *
 * Used by:
 * - balance_currency
 * - creditor_fx_payout_currency
 * - customer_currency
 * - instalment_schedule_currency
 * - negative_balance_limit_currency
 * - payment_currency
 * - payment_fx.Fx_currency
 * - payout_currency
 * - payout_fx.Fx_currency
 * - payout_item.TaxesItem.Currency
 * - refund_fx.Fx_currency
 * - scheme_identifier_currency
 */
enum BalanceEnum: string
{
    case AUD = 'AUD';
    case CAD = 'CAD';
    case DKK = 'DKK';
    case EUR = 'EUR';
    case GBP = 'GBP';
    case NZD = 'NZD';
    case SEK = 'SEK';
    case USD = 'USD';
}
