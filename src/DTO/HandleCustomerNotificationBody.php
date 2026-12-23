<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"customer_notifications":{"additionalProperties":false}}}')]
final class HandleCustomerNotificationBody extends DTO
{
    public stdClass $customer_notifications;
}
