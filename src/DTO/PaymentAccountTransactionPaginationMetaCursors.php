<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PaymentAccountTransactionPaginationMetaCursors extends DTO
{
    #[Required, NullableField]
    public ?string $after;

    #[Required, NullableField]
    public ?string $before;
}
