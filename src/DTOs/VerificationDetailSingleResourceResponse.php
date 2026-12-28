<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class VerificationDetailSingleResourceResponse extends DTO
{
    public VerificationDetail $verification_details;
}
