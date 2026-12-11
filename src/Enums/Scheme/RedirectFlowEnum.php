<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Scheme;

/**
 * The Direct Debit scheme of the mandate. If specified, the payment pages will only allow the set-up of a mandate for the specified scheme. It is recommended that you leave this blank so the most appropriate scheme is picked based on the customer's bank account.
 *
 * Used by:
 * - redirect_flow_scheme
 */
enum RedirectFlowEnum: string
{
    case Ach = 'ach';
    case Autogiro = 'autogiro';
    case Bacs = 'bacs';
    case Becs = 'becs';
    case BecsNz = 'becs_nz';
    case Betalingsservice = 'betalingsservice';
    case Pad = 'pad';
    case SepaCore = 'sepa_core';
}
