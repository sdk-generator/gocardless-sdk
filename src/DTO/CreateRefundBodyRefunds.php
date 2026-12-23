<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateRefundBodyRefunds extends DTO
{
    #[Required]
    public string|int $amount;

    #[Required]
    public CreateRefundBodyRefundsLinks $links;

    public stdClass $metadata;

    public ?string $reference;

    public string|int $total_amount_confirmation;
}
