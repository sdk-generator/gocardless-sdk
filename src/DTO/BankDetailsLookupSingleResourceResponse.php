<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BankDetailsLookupSingleResourceResponse extends DTO
{
    public BankDetailsLookup $bank_details_lookups;
}
