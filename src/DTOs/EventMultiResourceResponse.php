<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\EventMultiResourceResponseEvents;
use \SDKRuntime\Models\DTO;

final class EventMultiResourceResponse extends DTO
{
    public EventMultiResourceResponseEvents $events;

    public EventLinked $linked;

    public EventPaginationMeta $meta;
}
