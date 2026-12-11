<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The status of the bank account holder verification.
 *
 * - `pending`: We have triggered the verification, but the result has not come back yet.
 * - `completed`: The verification is complete and is ready to be used.
 *
 * Used by:
 * - bank_account_holder_verification_status
 * - billing_request.ActionsItem.Status
 */
enum AccountHolderVerificationStatusEnum: string
{
    case Completed = 'completed';
    case Pending = 'pending';
}
