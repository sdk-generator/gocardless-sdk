<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\CollectCustomerDetails\Post;

use \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\CollectCustomerDetails\Post\BillingRequests\{
    Customer, CustomerBillingDetail
};
use \SDKRuntime\Models\DTO;

final class BillingRequests extends DTO
{
    public Customer $customer;

    public CustomerBillingDetail $customer_billing_detail;
}
