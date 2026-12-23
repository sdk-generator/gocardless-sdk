<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\GetInstitutionsFromInstitutionResponse200InstitutionsItem;
use \TypedArray\TypedCollection;

final class GetInstitutionsFromInstitutionResponse200Institutions extends TypedCollection
{
    protected GetInstitutionsFromInstitutionResponse200InstitutionsItem $type;
}
