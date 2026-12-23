<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\InstitutionMultiResourceResponseInstitutions;
use \SDKRuntime\Models\DTO;

final class InstitutionMultiResourceResponse extends DTO
{
    public InstitutionMultiResourceResponseInstitutions $institutions;

    public InstitutionPaginationMeta $meta;
}
