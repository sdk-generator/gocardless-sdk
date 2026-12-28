<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestActions\Item\CollectCustomerDetails;

use \GoCardlessSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class IncompleteFields extends DTO
{
    public Strings $customer;

    public Strings $customer_billing_detail;
}
