<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\OutboundPaymentScheme;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateOutboundPaymentImportBodyOutboundPaymentImportsEntryItemsItem extends DTO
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
