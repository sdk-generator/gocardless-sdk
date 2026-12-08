<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions\Actions;

final class CustomerDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public \GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions\Actions\CollectCustomerDetails\DetailsCustomerDTO $customer;
    public \GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions\Actions\CollectCustomerDetails\BillingDetailDTO $customer_billing_detail;
}
