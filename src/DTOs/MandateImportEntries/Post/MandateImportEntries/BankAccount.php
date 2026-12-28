<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandateImportEntries\Post\MandateImportEntries;

use \stdClass;
use \GoCardlessSDK\Enums\CustomerBankAccountAccountType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BankAccount extends DTO
{
    #[Required]
    public string $account_holder_name;

    public ?string $account_number;

    public ?CustomerBankAccountAccountType $account_type;

    public ?string $bank_code;

    public ?string $branch_code;

    public ?string $country_code;

    public ?string $iban;

    public stdClass $metadata;
}
