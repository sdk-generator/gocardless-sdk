<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class WebhookSingleResourceResponse extends DTO
{
    public Webhook $webhooks;
}
