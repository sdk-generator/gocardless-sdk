<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Error\Errors;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $field;

    public stdClass $links;

    #[Required]
    public string $message;

    public stdClass $metadata;

    public string $reason;

    public string $request_pointer;
}
