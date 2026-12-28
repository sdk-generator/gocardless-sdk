<?php
declare(strict_types=1);

namespace GoCardlessSDK\Headers\CustomerBankAccounts\ByCustomerBankAccountId\Actions\Disable;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('GoCardless-Version'), Required]
    public string $GoCardlessVersion;
}
