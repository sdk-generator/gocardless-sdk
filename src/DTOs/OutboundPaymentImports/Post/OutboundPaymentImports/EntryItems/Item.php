<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPaymentImports\Post\OutboundPaymentImports\EntryItems;

use \stdClass;
use \GoCardlessSDK\Enums\OutboundPaymentScheme;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public int $amount;

    public ?stdClass $metadata;

    #[Required]
    public string $recipient_bank_account_id;

    public string $reference;

    #[Required]
    public OutboundPaymentScheme $scheme;
}
