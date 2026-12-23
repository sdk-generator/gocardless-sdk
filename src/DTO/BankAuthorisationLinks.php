<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BankAuthorisationLinks extends DTO
{
    public string $billing_request;

    public string $institution;
}
