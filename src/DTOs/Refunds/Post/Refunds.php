<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Refunds\Post;

use \stdClass;
use \GoCardlessSDK\DTOs\Refunds\Post\Refunds\Links;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Refunds extends DTO
{
    #[Required]
    public string|int $amount;

    #[Required]
    public Links $links;

    public stdClass $metadata;

    public ?string $reference;

    public string|int $total_amount_confirmation;
}
