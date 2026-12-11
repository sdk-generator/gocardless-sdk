<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Bank account type. Required for USD-denominated bank accounts. Must not be provided for bank accounts in other currencies. See [local details](https://docs.gocardless.com/docs/api-reference/local-bank-details#united-states) for more information.
 *
 * Used by:
 * - billing_request_flow_prefilled_bank_account.Account_type
 * - creditor_bank_account_account_type
 * - customer_bank_account_account_type
 * - mandate_pdf_account_type
 * - RedirectFlows.Post.Redirect_flows.Prefilled_bank_account.Account_type
 */
enum BankAccountAccountTypeEnum: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
