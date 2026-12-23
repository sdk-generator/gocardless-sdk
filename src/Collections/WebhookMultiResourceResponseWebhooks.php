<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Webhook;
use \TypedArray\TypedCollection;

final class WebhookMultiResourceResponseWebhooks extends TypedCollection
{
    protected Webhook $type;
}
