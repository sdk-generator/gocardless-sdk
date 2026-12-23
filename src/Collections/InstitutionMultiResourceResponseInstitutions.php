<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\Institution;
use \TypedArray\TypedCollection;

final class InstitutionMultiResourceResponseInstitutions extends TypedCollection
{
    protected Institution $type;
}
