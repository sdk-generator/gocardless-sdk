<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\InstitutionMultiResourceResponseInstitutions;
use \SDKRuntime\Models\DTO;

final class InstitutionMultiResourceResponse extends DTO
{
    public InstitutionMultiResourceResponseInstitutions $institutions;

    public InstitutionPaginationMeta $meta;
}
