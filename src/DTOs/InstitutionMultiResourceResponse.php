<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\InstitutionArray;
use \SDKRuntime\Models\DTO;

final class InstitutionMultiResourceResponse extends DTO
{
    public InstitutionArray $institutions;

    public InstitutionPaginationMeta $meta;
}
