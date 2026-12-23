<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ErrorErrors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Error extends DTO
{
    public int $code;

    public string $documentation_url;

    #[Required]
    public ErrorErrors $errors;

    #[Required]
    public string $message;

    #[Required]
    public string $request_id;

    public string $type;
}
