<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\{
    EventLinkedBillingRequests, EventLinkedCreditors, EventLinkedCustomers, EventLinkedInstalmentSchedules,
    EventLinkedMandates, EventLinkedOutboundPayments, EventLinkedPayerAuthorisations,
    EventLinkedPaymentAccountTransactions, EventLinkedPayments, EventLinkedPayouts, EventLinkedRefunds,
    EventLinkedSchemeIdentifiers, EventLinkedSubscriptions
};
use \SDKRuntime\Models\DTO;

final class EventLinked extends DTO
{
    public EventLinkedBillingRequests $billing_requests;

    public EventLinkedCreditors $creditors;

    public EventLinkedCustomers $customers;

    public EventLinkedInstalmentSchedules $instalment_schedules;

    public EventLinkedMandates $mandates;

    public EventLinkedOutboundPayments $outbound_payments;

    public EventLinkedPayerAuthorisations $payer_authorisations;

    public EventLinkedPaymentAccountTransactions $payment_account_transactions;

    public EventLinkedPayments $payments;

    public EventLinkedPayouts $payouts;

    public EventLinkedRefunds $refunds;

    public EventLinkedSchemeIdentifiers $scheme_identifiers;

    public EventLinkedSubscriptions $subscriptions;
}
