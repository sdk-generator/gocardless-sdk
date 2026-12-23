<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"instalment_schedules":{"additionalProperties":false}}}')]
final class CancelInstalmentScheduleBody extends DTO
{
    public stdClass $instalment_schedules;
}
