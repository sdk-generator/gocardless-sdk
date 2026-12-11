<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The creditor's verification status, indicating whether they can yet receive payouts. For more details on handling verification as a partner, see our ["Helping your users get verified" guide](https://docs.gocardless.com/docs/partner-integrations/getting-your-users-verified). One of:
 *
 * - `successful`: The creditor's account is fully verified, and they can receive payouts. Once a creditor has been successfully verified, they may in the future require further verification - for example, if they change their payout bank account, we will have to check that they own the new bank account before they can receive payouts again.
 * - `in_review`: The creditor has provided all of the information currently requested, and it is awaiting review by GoCardless before they can be verified and receive payouts.
 * - `action_required`: The creditor needs to provide further information to verify their account so they can receive payouts, and should visit the verification flow.
 *
 * Used by:
 * - creditor_verification_status
 */
enum VerificationStatusEnum: string
{
    case ActionRequired = 'action_required';
    case InReview = 'in_review';
    case Successful = 'successful';
}
