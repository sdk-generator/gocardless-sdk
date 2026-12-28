<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Payments\ByPaymentId\Actions\Retry\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class Payments extends DTO
{
    public ?string $charge_date;

    public stdClass $metadata;
}
