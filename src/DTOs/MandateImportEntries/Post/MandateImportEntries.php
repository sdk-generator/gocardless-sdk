<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandateImportEntries\Post;

use \GoCardlessSDK\DTOs\MandateImportEntries\Post\MandateImportEntries\{
    Amendment, BankAccount, Customer, Links, Mandate
};
use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class MandateImportEntries extends DTO
{
    public Amendment $amendment;

    #[Required]
    public BankAccount $bank_account;

    #[Required]
    public Customer $customer;

    #[Required]
    public Links $links;

    public Mandate $mandate;

    #[Length(max: 255), NullableField]
    public ?string $record_identifier;
}
