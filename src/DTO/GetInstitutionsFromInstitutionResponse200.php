<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\GetInstitutionsFromInstitutionResponse200Institutions;
use \SDKRuntime\Models\DTO;

final class GetInstitutionsFromInstitutionResponse200 extends DTO
{
    public GetInstitutionsFromInstitutionResponse200Institutions $institutions;

    public InstitutionPaginationMeta $meta;
}
