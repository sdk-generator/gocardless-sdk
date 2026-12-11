<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\InstalmentSchedules\ByInstalmentScheduleId\Actions\Cancel;

final class Post extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'instalment_schedules' => [
            'maxProperties' => 0,
        ],
    ];

    public \stdClass $instalment_schedules {
        set {
            $this->assigning('instalment_schedules', $value);
            $this->instalment_schedules = $value;
        }
    }
}
