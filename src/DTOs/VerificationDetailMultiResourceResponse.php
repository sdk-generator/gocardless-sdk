<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\VerificationDetailArray;
use \SDKRuntime\Models\DTO;

final class VerificationDetailMultiResourceResponse extends DTO
{
    public VerificationDetailPaginationMeta $meta;

    public VerificationDetailArray $verification_details;
}
