<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PayerAuthorisationIncompleteField extends DTO
{
    public string $field;

    public string $message;

    public string $request_pointer;
}
