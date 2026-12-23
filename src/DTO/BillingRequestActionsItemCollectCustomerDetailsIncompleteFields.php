<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class BillingRequestActionsItemCollectCustomerDetailsIncompleteFields extends DTO
{
    public Strings $customer;

    public Strings $customer_billing_detail;
}
