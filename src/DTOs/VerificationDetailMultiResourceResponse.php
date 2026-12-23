<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\VerificationDetailMultiResourceResponseVerificationDetails;
use \SDKRuntime\Models\DTO;

final class VerificationDetailMultiResourceResponse extends DTO
{
    public VerificationDetailPaginationMeta $meta;

    public VerificationDetailMultiResourceResponseVerificationDetails $verification_details;
}
