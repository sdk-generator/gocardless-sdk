<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class MandatePdf extends DTO
{
    public string $expires_at;

    public string $url;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
