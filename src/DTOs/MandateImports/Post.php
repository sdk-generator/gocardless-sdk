<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandateImports;

use \GoCardlessSDK\DTOs\MandateImports\Post\MandateImports;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public MandateImports $mandate_imports;
}
