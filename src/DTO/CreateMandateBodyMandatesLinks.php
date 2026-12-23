<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateMandateBodyMandatesLinks extends DTO
{
    public string $creditor;

    #[Required]
    public string $customer_bank_account;
}
