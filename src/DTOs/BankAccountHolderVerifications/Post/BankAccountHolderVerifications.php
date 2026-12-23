<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BankAccountHolderVerifications\Post;

use \GoCardlessSDK\DTOs\BankAccountHolderVerifications\Post\BankAccountHolderVerifications\Links;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class BankAccountHolderVerifications extends DTO
{
    #[Required]
    public Links $links;

    public ?string $reference;

    #[Wire('type')]
    public const string TYPE = 'confirmation_of_payee';
}
