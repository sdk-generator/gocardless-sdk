<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Describes whether we inferred the institution from the provided bank account details. One of:
 * - `not_needed`: we won't attempt to infer the institution as it is not needed. Either because it was manually selected or the billing request does not support this feature
 * - `pending`: we are waiting on the bank details in order to infer the institution
 * - `failed`: we weren't able to infer the institution
 * - `success`: we inferred the institution and added it to the resources of a Billing Request
 *
 * Used by:
 * - billing_request.ActionsItem.Institution_guess_status
 */
enum InstitutionGuessStatusEnum: string
{
    case Failed = 'failed';
    case NotNeeded = 'not_needed';
    case Pending = 'pending';
    case Success = 'success';
}
