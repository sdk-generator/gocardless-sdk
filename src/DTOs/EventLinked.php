<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\{
    BillingRequestArray, CreditorArray, CustomerArray, InstalmentScheduleArray, MandateArray, OutboundPaymentArray,
    PayerAuthorisationArray, PaymentAccountTransactionArray, PaymentArray, PayoutArray, RefundArray,
    SchemeIdentifierArray, SubscriptionArray
};
use \SDKRuntime\Models\DTO;

final class EventLinked extends DTO
{
    public BillingRequestArray $billing_requests;

    public CreditorArray $creditors;

    public CustomerArray $customers;

    public InstalmentScheduleArray $instalment_schedules;

    public MandateArray $mandates;

    public OutboundPaymentArray $outbound_payments;

    public PayerAuthorisationArray $payer_authorisations;

    public PaymentAccountTransactionArray $payment_account_transactions;

    public PaymentArray $payments;

    public PayoutArray $payouts;

    public RefundArray $refunds;

    public SchemeIdentifierArray $scheme_identifiers;

    public SubscriptionArray $subscriptions;
}
