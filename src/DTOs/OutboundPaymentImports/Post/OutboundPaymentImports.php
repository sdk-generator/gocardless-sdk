<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPaymentImports\Post;

use \GoCardlessSDK\Collections\OutboundPaymentImports\Post\OutboundPaymentImports\EntryItems;
use \GoCardlessSDK\DTOs\OutboundPaymentImports\Post\OutboundPaymentImports\Links;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImports extends DTO
{
    #[Required]
    public EntryItems $entry_items;

    public Links $links;
}
