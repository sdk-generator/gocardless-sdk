<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\DTOs\BillingRequestResources\{Customer, CustomerBankAccount, CustomerBillingDetail, Mandate};
use \SDKRuntime\Models\DTO;

final class BillingRequestResources extends DTO
{
    public Customer $customer;

    public ?CustomerBankAccount $customer_bank_account;

    public CustomerBillingDetail $customer_billing_detail;

    public Mandate $mandate;
}
