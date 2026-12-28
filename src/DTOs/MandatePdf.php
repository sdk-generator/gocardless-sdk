<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MandatePdf extends DTO
{
    public string $expires_at;

    public string $url;
}
