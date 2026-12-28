<?php
declare(strict_types=1);

namespace GoCardlessSDK\Headers\CustomerBankAccounts\ByCustomerBankAccountId;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Put extends Headers
{
    #[Wire('GoCardless-Version'), Required]
    public string $GoCardlessVersion;
}
