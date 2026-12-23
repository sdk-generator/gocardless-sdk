<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments\Post;

use \stdClass;
use \GoCardlessSDK\DTOs\OutboundPayments\Post\OutboundPayments\Links;
use \GoCardlessSDK\Enums\OutboundPaymentScheme;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OutboundPayments extends DTO
{
    #[Required]
    public int $amount;

    public string $description;

    public string $execution_date;

    #[Required]
    public Links $links;

    public ?stdClass $metadata;

    public string $reference;

    #[Required]
    public OutboundPaymentScheme $scheme;
}
