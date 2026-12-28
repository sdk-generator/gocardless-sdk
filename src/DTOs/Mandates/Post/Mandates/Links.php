<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Mandates\Post\Mandates;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public string $creditor;

    #[Required]
    public string $customer_bank_account;
}
