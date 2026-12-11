<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\OutboundPaymentImports\Post\OutboundPaymentImports;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\OutboundPaymentImports\Post\OutboundPaymentImports\EntryItemsDTO> */
final class EntryItemsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\OutboundPaymentImports\Post\OutboundPaymentImports\EntryItemsDTO::class;
}
