<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\CustomerMultiResourceResponseCustomers;
use \SDKRuntime\Models\DTO;

final class CustomerMultiResourceResponse extends DTO
{
    public CustomerMultiResourceResponseCustomers $customers;

    public CustomerPaginationMeta $meta;
}
