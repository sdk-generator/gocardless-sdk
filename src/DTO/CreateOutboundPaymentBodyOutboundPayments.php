<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\OutboundPaymentScheme;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateOutboundPaymentBodyOutboundPayments extends DTO
{
    #[Required]
    public int $amount;

    public string $description;

    public string $execution_date;

    #[Required]
    public CreateOutboundPaymentBodyOutboundPaymentsLinks $links;

    public ?stdClass $metadata;

    public string $reference;

    #[Required]
    public OutboundPaymentScheme $scheme;
}
