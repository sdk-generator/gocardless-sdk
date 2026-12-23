<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CollectCustomerDetailsBillingRequestBodyBillingRequests extends DTO
{
    public CollectCustomerDetailsBillingRequestBodyBillingRequestsCustomer $customer;

    public CollectCustomerDetailsBillingRequestBodyBillingRequestsCustomerBillingDetail $customer_billing_detail;
}
