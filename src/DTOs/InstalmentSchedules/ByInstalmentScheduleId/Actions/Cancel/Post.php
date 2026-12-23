<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\InstalmentSchedules\ByInstalmentScheduleId\Actions\Cancel;

use \stdClass;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"instalment_schedules":{"additionalProperties":false}}}')]
final class Post extends DTO
{
    public stdClass $instalment_schedules;
}
