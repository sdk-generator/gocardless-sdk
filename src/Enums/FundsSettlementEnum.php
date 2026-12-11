<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * This field will decide how GoCardless handles settlement of funds from the customer.
 *
 * - `managed` will be moved through GoCardless' account, batched, and payed out.
 * - `direct` will be a direct transfer from the payer's account to the merchant where
 *   invoicing will be handled separately.
 *
 * Used by:
 * - billing_request_funds_settlement
 * - mandate_funds_settlement
 */
enum FundsSettlementEnum: string
{
    case Direct = 'direct';
    case Managed = 'managed';
}
