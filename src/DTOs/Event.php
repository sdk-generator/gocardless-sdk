<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\{EventCustomerNotifications, ValueMap};
use \GoCardlessSDK\Enums\EventResourceType;
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class Event extends DTO
{
    public string $action;

    public string $created_at;

    public ?EventCustomerNotifications $customer_notifications;

    public EventDetails $details;

    public string $id;

    public EventLinks $links;

    public stdClass $metadata;

    public stdClass $resource_metadata;

    public EventResourceType $resource_type;

    public EventSource $source;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
