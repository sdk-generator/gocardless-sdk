<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\SortField;

/**
 * Field by which to sort records.
 * One of:
 *
 * - `charge_date`
 * - `amount`
 *
 * Used by:
 * - payment_sort_field
 */
enum PaymentEnum: string
{
    case Amount = 'amount';
    case ChargeDate = 'charge_date';
}
