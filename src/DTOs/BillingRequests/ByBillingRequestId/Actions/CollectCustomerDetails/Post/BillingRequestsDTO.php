<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\CollectCustomerDetails\Post;

final class BillingRequestsDTO extends \SDKGenerator\Runtime\DTO
{
    public \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\CollectCustomerDetails\Post\BillingRequests\RequestsCustomerDTO $customer;
    public \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\CollectCustomerDetails\Post\BillingRequests\BillingDetailDTO $customer_billing_detail;
}
