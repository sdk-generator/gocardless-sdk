<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The direction of the transaction. Debits mean money leaving the account (e.g. outbound payment), while credits signify money coming in (e.g. manual top-up).
 *
 * Used by:
 * - payment_account_transaction_direction
 */
enum AccountTransactionDirectionEnum: string
{
    case Credit = 'credit';
    case Debit = 'debit';
}
