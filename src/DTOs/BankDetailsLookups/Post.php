<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BankDetailsLookups;

use \GoCardlessSDK\DTOs\BankDetailsLookups\Post\BankDetailsLookups;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public BankDetailsLookups $bank_details_lookups;
}
