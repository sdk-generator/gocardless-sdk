<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\Webhook;
use \TypedArray\TypedCollection;

final class WebhookMultiResourceResponseWebhooks extends TypedCollection
{
    protected Webhook $type;
}
