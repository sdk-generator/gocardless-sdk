<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Status;

/**
 * One of:
 *
 * - `created`: The PayerAuthorisation has been created, and not been confirmed yet
 * - `submitted`: The payer information has been submitted
 * - `confirmed`: PayerAuthorisation is confirmed and resources are ready to be created
 * - `completed`: The PayerAuthorisation has been completed and customer, bank_account and mandate has been created
 * - `failed`: The PayerAuthorisation has failed and customer, bank_account and mandate is not created
 *
 * Used by:
 * - payer_authorisation_status
 */
enum PayerAuthorisationEnum: string
{
    case Completed = 'completed';
    case Confirmed = 'confirmed';
    case Created = 'created';
    case Failed = 'failed';
    case Submitted = 'submitted';
}
