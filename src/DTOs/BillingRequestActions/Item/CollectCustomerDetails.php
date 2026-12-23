<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestActions\Item;

use \GoCardlessSDK\DTOs\BillingRequestActions\Item\CollectCustomerDetails\IncompleteFields;
use \SDKRuntime\Models\DTO;

final class CollectCustomerDetails extends DTO
{
    public ?string $default_country_code;

    public IncompleteFields $incomplete_fields;
}
