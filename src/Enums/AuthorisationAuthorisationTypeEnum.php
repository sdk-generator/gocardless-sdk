<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Type of authorisation, can be 'mandate', 'payment' or 'ais'.
 *
 * Used by:
 * - bank_authorisation_authorisation_type
 * - billing_request.ActionsItem.Bank_authorisation.Authorisation_type
 */
enum AuthorisationAuthorisationTypeEnum: string
{
    case Ais = 'ais';
    case Mandate = 'mandate';
    case Payment = 'payment';
}
