<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MandateImportEntryLinks extends DTO
{
    public string $customer;

    public string $customer_bank_account;

    public string $mandate;

    #[Required]
    public string $mandate_import;
}
