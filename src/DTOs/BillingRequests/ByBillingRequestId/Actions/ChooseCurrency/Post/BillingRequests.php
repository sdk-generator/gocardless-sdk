<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\ChooseCurrency\Post;

use \stdClass;
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class BillingRequests extends DTO
{
    #[Required, NullableField]
    public ?string $currency;

    public stdClass $metadata;
}
