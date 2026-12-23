<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class VerificationDetailSingleResourceResponse extends DTO
{
    public VerificationDetail $verification_details;
}
