<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BankAuthorisations\Post\BankAuthorisations;

use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public string $billing_request;
}
