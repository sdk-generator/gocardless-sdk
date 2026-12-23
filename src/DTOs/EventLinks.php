<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EventLinks extends DTO
{
    public string $bank_authorisation;

    public string $billing_request;

    public string $billing_request_flow;

    public string $creditor;

    public string $customer;

    public string $customer_bank_account;

    public string $instalment_schedule;

    public string $mandate;

    public string $mandate_request;

    public string $mandate_request_mandate;

    public string $new_customer_bank_account;

    public string $new_mandate;

    public string $organisation;

    public string $outbound_payment;

    public string $parent_event;

    public string $payer_authorisation;

    public string $payment;

    public string $payment_account_transaction;

    public string $payment_request_payment;

    public string $payout;

    public string $previous_customer_bank_account;

    public string $refund;

    public string $scheme_identifier;

    public string $subscription;
}
