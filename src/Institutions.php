<?php

declare(strict_types=1);

namespace GoCardlessSDK;

final class Institutions extends \GoCardlessSDK\GoCardlessAPISDK
{
    /** GET /institutions [operationId: list_institution] */
    /**
     * List Institutions
     *
     * Returns a list of supported institutions.
     */
    public static function get(?\GoCardlessSDK\Params\Query\Institutions\Get $query = null, ?\GoCardlessSDK\Headers\Institutions\Get $headers = null): \GoCardlessSDK\DTOs\Institution\MultiResource\Response
    {
        return self::client()->resource(\GoCardlessSDK\Resources\Institutions::class)->get($query, $headers);
    }
}
