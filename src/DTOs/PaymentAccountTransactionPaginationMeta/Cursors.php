<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\PaymentAccountTransactionPaginationMeta;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Cursors extends DTO
{
    #[Required, NullableField]
    public ?string $after;

    #[Required, NullableField]
    public ?string $before;
}
