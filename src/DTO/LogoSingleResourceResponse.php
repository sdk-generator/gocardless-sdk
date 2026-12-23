<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class LogoSingleResourceResponse extends DTO
{
    public Logo $logos;
}
