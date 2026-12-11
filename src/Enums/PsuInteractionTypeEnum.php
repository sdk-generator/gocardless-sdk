<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Indicates how a Variable Recurring Payment (VRP) is initiated, by or on behalf of the payer.
 *
 * - `in_session`: The payer is actively participating in the payment creation session.
 * - `off_session`: The payer is not present during the transaction, and the payment is initiated by the merchant based on an established consent (e.g., a recurring subscription payment).
 *
 * Used by:
 * - payment_psu_interaction_type
 */
enum PsuInteractionTypeEnum: string
{
    case InSession = 'in_session';
    case OffSession = 'off_session';
}
