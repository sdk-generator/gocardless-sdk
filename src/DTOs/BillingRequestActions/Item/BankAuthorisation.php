<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestActions\Item;

use \GoCardlessSDK\Enums\{Adapter, AuthorisationType};
use \SDKRuntime\Models\DTO;

final class BankAuthorisation extends DTO
{
    public Adapter $adapter;

    public AuthorisationType $authorisation_type;
}
