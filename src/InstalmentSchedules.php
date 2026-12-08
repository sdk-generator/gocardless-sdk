<?php

declare(strict_types=1);

namespace GoCardlessSDK;

final class InstalmentSchedules extends \GoCardlessSDK\GoCardlessAPISDK
{
    /** GET /instalment_schedules [operationId: list_instalment_schedule] */
    /**
     * List instalment schedules
     *
     * Returns a [cursor-paginated](https://docs.gocardless.com/docs/api-reference/data-conventions#cursor-pagination) list of your instalment schedules.
     */
    public static function get(?\GoCardlessSDK\Params\Query\InstalmentSchedules\Get $query = null, ?\GoCardlessSDK\Headers\InstalmentSchedules\Get $headers = null): \GoCardlessSDK\DTOs\InstalmentSchedule\MultiResource\Response
    {
        return self::client()->resource(\GoCardlessSDK\Resources\InstalmentSchedules::class)->get($query, $headers);
    }

    /** GET /instalment_schedules/{instalment_schedule_id} [operationId: get_instalment_schedules] */
    /**
     * Get a single instalment schedule
     *
     * Retrieves the details of an existing instalment schedule.
     */
    public static function getByInstalmentScheduleId(string $instalment_schedule_id, ?\GoCardlessSDK\Headers\InstalmentSchedules\ByInstalmentScheduleId\Get $headers = null): \GoCardlessSDK\DTOs\InstalmentSchedule\SingleResource\Response
    {
        return self::client()->resource(\GoCardlessSDK\Resources\InstalmentSchedules::class)->getByInstalmentScheduleId($instalment_schedule_id, $headers);
    }

    /** PUT /instalment_schedules/{instalment_schedule_id} [operationId: update_instalment_schedules] */
    /**
     * Update an instalment schedule
     *
     * Updates an instalment schedule. This accepts only the metadata parameter.
     */
    public static function putByInstalmentScheduleId(string $instalment_schedule_id, \GoCardlessSDK\DTOs\InstalmentSchedules\ByInstalmentScheduleId\Put|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\GoCardlessSDK\Headers\InstalmentSchedules\ByInstalmentScheduleId\Put $headers = null): \GoCardlessSDK\DTOs\InstalmentSchedule\SingleResource\Response
    {
        return self::client()->resource(\GoCardlessSDK\Resources\InstalmentSchedules::class)->putByInstalmentScheduleId($instalment_schedule_id, $body, $headers);
    }
}
