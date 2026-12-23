<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\{Adapter, AuthorisationType};
use \SDKRuntime\Models\DTO;

final class BillingRequestActionsItemBankAuthorisation extends DTO
{
    public Adapter $adapter;

    public AuthorisationType $authorisation_type;
}
