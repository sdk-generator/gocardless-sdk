<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * A bank payment scheme for this bank account.
 *
 * Used by:
 * - bank_details_lookup_scheme
 * - mandate_import_scheme
 * - payer_authorisation_mandate.Scheme
 * - MandateImports.Post.Mandate_imports.Scheme
 */
enum DetailsLookupSchemeEnum: string
{
    case Ach = 'ach';
    case Autogiro = 'autogiro';
    case Bacs = 'bacs';
    case Becs = 'becs';
    case BecsNz = 'becs_nz';
    case Betalingsservice = 'betalingsservice';
    case FasterPayments = 'faster_payments';
    case Pad = 'pad';
    case PayTo = 'pay_to';
    case SepaCore = 'sepa_core';
}
