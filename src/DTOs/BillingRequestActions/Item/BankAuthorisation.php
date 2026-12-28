<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestActions\Item;

use \GoCardlessSDK\Enums\BillingRequestActions\Item\{BankAuthorisationAdapter, BankAuthorisationAuthorisationType};
use \SDKRuntime\Models\DTO;

final class BankAuthorisation extends DTO
{
    public BankAuthorisationAdapter $adapter;

    public BankAuthorisationAuthorisationType $authorisation_type;
}
