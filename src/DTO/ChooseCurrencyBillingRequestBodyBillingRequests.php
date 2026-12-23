<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ChooseCurrencyBillingRequestBodyBillingRequests extends DTO
{
    #[Required, NullableField]
    public ?string $currency;

    public stdClass $metadata;
}
