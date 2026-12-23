<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{CustomerNotificationActionTaken, CustomerNotificationType};
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class CustomerNotification extends DTO
{
    public CustomerNotificationActionTaken $action_taken;

    public ?string $action_taken_at;

    public ?string $action_taken_by;

    public string $id;

    public CustomerNotificationLinks $links;

    public CustomerNotificationType $type;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
