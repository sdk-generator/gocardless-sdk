<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The result of the payer name verification check performed during the lookup. `null` if no check was performed.
 *
 * - `full`: The name provided matches the name held by the bank.
 * - `close`: The name provided is a close but not exact match to the name held by the bank.
 * - `cannot_perform_verification`: A verification was attempted but could not be completed. This can happen for a number of reasons, including the account holder's bank not participating in the verification scheme, the account not being eligible for verification (e.g. the account holder has opted out), or the bank details not being resolvable, among others.
 * - `null`: No check was performed, because the scheme does not support Payer Name Verification or no account holder name was provided.
 *
 * Used by:
 * - bank_details_lookup_payer_name_verification_result
 * - customer_bank_account_payer_name_verification_result
 */
enum DetailsLookupPayerNameVerificationResultEnum: string
{
    case CannotPerformVerification = 'cannot_perform_verification';
    case Close = 'close';
    case Full = 'full';
}
