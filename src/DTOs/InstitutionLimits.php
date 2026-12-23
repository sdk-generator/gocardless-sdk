<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class InstitutionLimits extends DTO
{
    public ?stdClass $daily;

    public ?stdClass $single;
}
