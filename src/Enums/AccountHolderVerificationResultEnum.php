<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Result of the verification, could be one of
 *
 * - `full_match`: The verification has confirmed that the account name exactly matches the details provided.
 * - `partial_match`: The verification has confirmed that the account name is similar but does not match to the details provided.
 * - `no_match`: The verification concludes the provided name does not match the account details.
 * - `unable_to_match`: The verification could not be performed due to recipient bank issues or technical issues
 *
 * Used by:
 * - bank_account_holder_verification_result
 * - outbound_payment_import_entry_verification_result
 * - outbound_payment_verifications.Recipient_bank_account_holder_verification.Result
 */
enum AccountHolderVerificationResultEnum: string
{
    case FullMatch = 'full_match';
    case NoMatch = 'no_match';
    case PartialMatch = 'partial_match';
    case UnableToMatch = 'unable_to_match';
}
