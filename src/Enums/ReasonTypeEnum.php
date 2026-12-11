<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The reason you wish to block this payer, can currently be one of 'identity_fraud',
 * 'no_intent_to_pay', 'unfair_chargeback'. If the reason isn't captured by one of the
 * above then 'other' can be selected but you must provide a reason description.
 *
 * Used by:
 * - block_reason_type
 */
enum ReasonTypeEnum: string
{
    case IdentityFraud = 'identity_fraud';
    case NoIntentToPay = 'no_intent_to_pay';
    case Other = 'other';
    case UnfairChargeback = 'unfair_chargeback';
}
