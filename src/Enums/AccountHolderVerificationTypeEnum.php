<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Type of the verification that has been performed
 * eg. [Confirmation of Payee](https://www.wearepay.uk/what-we-do/overlay-services/confirmation-of-payee/)
 *
 * Used by:
 * - bank_account_holder_verification_type
 * - outbound_payment_verifications.Recipient_bank_account_holder_verification.Type
 */
enum AccountHolderVerificationTypeEnum: string
{
    case ConfirmationOfPayee = 'confirmation_of_payee';
}
