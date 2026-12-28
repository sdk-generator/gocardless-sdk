<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BankDetailsLookupSingleResourceResponse extends DTO
{
    public BankDetailsLookup $bank_details_lookups;
}
