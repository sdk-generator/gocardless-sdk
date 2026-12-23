<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateVerificationDetailBody extends DTO
{
    public CreateVerificationDetailBodyVerificationDetails $verification_details;
}
