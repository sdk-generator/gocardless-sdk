<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BillingRequestResources extends DTO
{
    public BillingRequestResourcesCustomer $customer;

    public ?BillingRequestResourcesCustomerBankAccount $customer_bank_account;

    public BillingRequestResourcesCustomerBillingDetail $customer_billing_detail;

    public BillingRequestResourcesMandate $mandate;
}
