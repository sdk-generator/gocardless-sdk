<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListBlockQueryCreatedAt;
use \GoCardlessSDK\Enums\{BlockBlockType, BlockReasonType};
use \SDKRuntime\Request\QueryParams;

final class ListBlockQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public BlockBlockType $block_type;

    public ListBlockQueryCreatedAt $created_at;

    public int|string $limit;

    public BlockReasonType $reason_type;
}
