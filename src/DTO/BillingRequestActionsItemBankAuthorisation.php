<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\{Adapter, BankAuthorisationAuthorisationType};
use \SDKRuntime\Models\DTO;

final class BillingRequestActionsItemBankAuthorisation extends DTO
{
    public Adapter $adapter;

    public BankAuthorisationAuthorisationType $authorisation_type;
}
