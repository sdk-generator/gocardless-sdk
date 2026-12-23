<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\PayoutItemMultiResourceResponsePayoutItems;
use \SDKRuntime\Models\DTO;

final class PayoutItemMultiResourceResponse extends DTO
{
    public PayoutItemPaginationMeta $meta;

    public PayoutItemMultiResourceResponsePayoutItems $payout_items;
}
