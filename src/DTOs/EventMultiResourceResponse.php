<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\EventArray;
use \SDKRuntime\Models\DTO;

final class EventMultiResourceResponse extends DTO
{
    public EventArray $events;

    public EventLinked $linked;

    public EventPaginationMeta $meta;
}
