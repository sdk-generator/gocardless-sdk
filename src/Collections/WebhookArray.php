<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Webhook;
use \TypedArray\TypedCollection;

final class WebhookArray extends TypedCollection
{
    protected Webhook $type;
}
