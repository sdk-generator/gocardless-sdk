<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BillingRequestLinks extends DTO
{
    public string $account_information_request;

    public string $bank_authorisation;

    public string $creditor;

    public string $customer;

    public string $customer_bank_account;

    public string $customer_billing_detail;

    public string $instalment_schedule_request;

    public string $instalment_schedule_request_instalment_schedule;

    public string $mandate_request;

    public string $mandate_request_mandate;

    public string $organisation;

    public string $payment_provider;

    public string $payment_request;

    public string $payment_request_payment;

    public string $subscription_request;

    public string $subscription_request_subscription;
}
