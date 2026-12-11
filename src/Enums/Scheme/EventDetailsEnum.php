<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Scheme;

/**
 * A bank payment scheme. Set when a bank is the origin of the event.
 *
 * Used by:
 * - event_details.Scheme
 */
enum EventDetailsEnum: string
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
    case SepaCor1 = 'sepa_cor1';
    case SepaCore = 'sepa_core';
    case SepaCreditTransfer = 'sepa_credit_transfer';
    case SepaInstantCreditTransfer = 'sepa_instant_credit_transfer';
}
