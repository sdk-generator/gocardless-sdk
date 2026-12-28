<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Blocks\BlockByRef\Post;

use \GoCardlessSDK\Enums\{BlockReasonType, BlockReferenceType};
use \SDKRuntime\Models\DTO;

final class Blocks extends DTO
{
    public ?bool $active;

    public ?string $reason_description;

    public BlockReasonType $reason_type;

    public BlockReferenceType $reference_type;

    public string $reference_value;
}
