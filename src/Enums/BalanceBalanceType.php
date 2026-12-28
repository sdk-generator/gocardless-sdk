<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum BalanceBalanceType: string
{
    case ConfirmedFunds = 'confirmed_funds';
    case PendingPaymentsSubmitted = 'pending_payments_submitted';
    case PendingPayouts = 'pending_payouts';
}
