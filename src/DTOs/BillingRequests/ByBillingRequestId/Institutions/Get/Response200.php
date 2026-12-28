<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Institutions\Get;

use \GoCardlessSDK\Collections\BillingRequests\ByBillingRequestId\Institutions\Get\Response200\Institutions;
use \GoCardlessSDK\DTOs\InstitutionPaginationMeta;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Institutions $institutions;

    public InstitutionPaginationMeta $meta;
}
