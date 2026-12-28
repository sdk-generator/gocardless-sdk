<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\CustomerArray;
use \SDKRuntime\Models\DTO;

final class CustomerMultiResourceResponse extends DTO
{
    public CustomerArray $customers;

    public CustomerPaginationMeta $meta;
}
