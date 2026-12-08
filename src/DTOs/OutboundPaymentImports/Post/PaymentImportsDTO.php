<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPaymentImports\Post;

final class PaymentImportsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'entry_items',
    ];

    public \GoCardlessSDK\Collections\OutboundPaymentImports\Post\OutboundPaymentImports\EntryItemsCollection $entry_items;
    public \GoCardlessSDK\DTOs\OutboundPaymentImports\Post\OutboundPaymentImports\ImportsLinksDTO $links;
}
