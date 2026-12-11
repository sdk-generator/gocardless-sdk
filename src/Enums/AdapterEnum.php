<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Which authorisation adapter will be used to power these authorisations (GoCardless internal use only)
 *
 * Used by:
 * - billing_request.ActionsItem.Bank_authorisation.Adapter
 */
enum AdapterEnum: string
{
    case Ais = 'ais';
    case BankPayRecurring = 'bank_pay_recurring';
    case BankidAis = 'bankid_ais';
    case OpenBankingGatewayAis = 'open_banking_gateway_ais';
    case OpenBankingGatewayPis = 'open_banking_gateway_pis';
}
