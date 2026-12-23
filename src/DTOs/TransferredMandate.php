<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class TransferredMandate extends DTO
{
    public string $encrypted_customer_bank_details;

    public string $encrypted_decryption_key;

    public TransferredMandateLinks $links;

    public string $public_key_id;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
