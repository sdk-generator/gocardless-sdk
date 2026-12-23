<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BillingRequestActionsItemCollectCustomerDetails extends DTO
{
    public ?string $default_country_code;

    public BillingRequestActionsItemCollectCustomerDetailsIncompleteFields $incomplete_fields;
}
