<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\VerificationDetails;

use \GoCardlessSDK\DTOs\VerificationDetails\Post\VerificationDetails;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public VerificationDetails $verification_details;
}
