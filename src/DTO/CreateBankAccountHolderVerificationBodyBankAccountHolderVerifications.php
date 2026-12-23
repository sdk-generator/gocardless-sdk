<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class CreateBankAccountHolderVerificationBodyBankAccountHolderVerifications extends DTO
{
    #[Required]
    public CreateBankAccountHolderVerificationBodyBankAccountHolderVerificationsLinks $links;

    public ?string $reference;

    #[Wire('type')]
    public const string TYPE = 'confirmation_of_payee';
}
