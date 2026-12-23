<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\MandateMultiResourceResponseMandates;
use \SDKRuntime\Models\DTO;

final class MandateMultiResourceResponse extends DTO
{
    public MandateMultiResourceResponseMandates $mandates;

    public MandatePaginationMeta $meta;
}
