<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTOs\Blocks\Get\Query\CreatedAt;
use \GoCardlessSDK\Enums\{BlockBlockType, BlockReasonType};
use \SDKRuntime\Request\QueryParams;

final class ListBlockQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public BlockBlockType $block_type;

    public CreatedAt $created_at;

    public int|string $limit;

    public BlockReasonType $reason_type;
}
