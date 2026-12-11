<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The resource type of a linked resource that can be requested via the `include` query parameter.
 *
 * Used by:
 * - event_include_resource_type
 */
enum IncludeResourceTypeEnum: string
{
    case BillingRequest = 'billing_request';
    case Creditor = 'creditor';
    case Customer = 'customer';
    case InstalmentSchedule = 'instalment_schedule';
    case Mandate = 'mandate';
    case OutboundPayment = 'outbound_payment';
    case PayerAuthorisation = 'payer_authorisation';
    case Payment = 'payment';
    case PaymentAccountTransaction = 'payment_account_transaction';
    case Payout = 'payout';
    case Refund = 'refund';
    case SchemeIdentifier = 'scheme_identifier';
    case Subscription = 'subscription';
}
