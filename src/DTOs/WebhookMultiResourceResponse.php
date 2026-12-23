<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\WebhookMultiResourceResponseWebhooks;
use \SDKRuntime\Models\DTO;

final class WebhookMultiResourceResponse extends DTO
{
    public WebhookPaginationMeta $meta;

    public WebhookMultiResourceResponseWebhooks $webhooks;
}
