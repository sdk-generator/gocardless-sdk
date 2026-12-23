<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions\Actions;

use \GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions\Actions\CollectCustomerDetails\{
    Customer, CustomerBillingDetail
};
use \SDKRuntime\Models\DTO;

final class CollectCustomerDetails extends DTO
{
    public Customer $customer;

    public CustomerBillingDetail $customer_billing_detail;
}
