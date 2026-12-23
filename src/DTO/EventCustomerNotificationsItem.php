<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class EventCustomerNotificationsItem extends DTO
{
    public string $deadline;

    public string $id;

    public bool $mandatory;

    public string $type;
}
