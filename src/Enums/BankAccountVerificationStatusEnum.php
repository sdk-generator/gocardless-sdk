<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Verification status of the Bank Account. Can be one of `pending`, `in_review` or `successful`
 *
 * Used by:
 * - creditor_bank_account_verification_status
 */
enum BankAccountVerificationStatusEnum: string
{
    case CouldNotVerify = 'could_not_verify';
    case InReview = 'in_review';
    case Pending = 'pending';
    case Successful = 'successful';
}
