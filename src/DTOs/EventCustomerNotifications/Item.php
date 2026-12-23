<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\EventCustomerNotifications;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $deadline;

    public string $id;

    public bool $mandatory;

    public string $type;
}
