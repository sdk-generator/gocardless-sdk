<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateBankAuthorisationBodyBankAuthorisationsLinks extends DTO
{
    public string $billing_request;
}
