<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTOs\Webhooks\Get\Query\CreatedAt;
use \SDKRuntime\Request\QueryParams;

final class ListWebhookQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public CreatedAt $created_at;

    public string|bool $is_test;

    public int|string $limit;

    public string|bool $successful;
}
