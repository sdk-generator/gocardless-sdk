<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * (Optional) Specifies the type of authorisation agreed between the payer and merchant. It can be set to one-off, recurring or standing for ACH, or single, recurring and sporadic for PAD.
 *
 * Used by:
 * - mandate_consent_type
 */
enum ConsentTypeEnum: string
{
    case OneOff = 'one_off';
    case Recurring = 'recurring';
    case Single = 'single';
    case Sporadic = 'sporadic';
    case Standing = 'standing';
}
