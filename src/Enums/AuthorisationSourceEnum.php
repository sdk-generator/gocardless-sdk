<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * This field is ACH specific, sometimes referred to as [SEC code](https://www.moderntreasury.com/learn/sec-codes).
 *
 * This is the way that the payer gives authorisation to the merchant.
 *   web: Authorisation is Internet Initiated or via Mobile Entry (maps to SEC code: WEB)
 *   telephone: Authorisation is provided orally over telephone (maps to SEC code: TEL)
 *   paper: Authorisation is provided in writing and signed, or similarly authenticated (maps to SEC code: PPD)
 *
 * Used by:
 * - billing_request_authorisation_source
 * - mandate_authorisation_source
 */
enum AuthorisationSourceEnum: string
{
    case Paper = 'paper';
    case Telephone = 'telephone';
    case Web = 'web';
}
