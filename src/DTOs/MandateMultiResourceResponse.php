<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\MandateArray;
use \SDKRuntime\Models\DTO;

final class MandateMultiResourceResponse extends DTO
{
    public MandateArray $mandates;

    public MandatePaginationMeta $meta;
}
