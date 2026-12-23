<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateBankDetailsLookupBody extends DTO
{
    public CreateBankDetailsLookupBodyBankDetailsLookups $bank_details_lookups;
}
