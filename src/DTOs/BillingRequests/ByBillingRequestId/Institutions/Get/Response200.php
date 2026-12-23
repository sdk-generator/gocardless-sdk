<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Institutions\Get;

use \GoCardlessSDK\Collections\GetInstitutionsFromInstitutionResponse200Institutions;
use \GoCardlessSDK\DTOs\InstitutionPaginationMeta;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public GetInstitutionsFromInstitutionResponse200Institutions $institutions;

    public InstitutionPaginationMeta $meta;
}
