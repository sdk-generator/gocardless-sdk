<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{BlockBlockType, BlockReasonType};
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class Block extends DTO
{
    public ?bool $active;

    public BlockBlockType $block_type;

    public string $created_at;

    public string $id;

    public ?string $reason_description;

    public BlockReasonType $reason_type;

    public string $resource_reference;

    public string $updated_at;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
