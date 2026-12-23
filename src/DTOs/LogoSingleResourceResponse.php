<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class LogoSingleResourceResponse extends DTO
{
    public Logo $logos;
}
