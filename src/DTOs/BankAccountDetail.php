<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class BankAccountDetail extends DTO
{
    public string $ciphertext;

    public string $encrypted_key;

    public string $iv;

    public string $protected;

    public string $tag;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
