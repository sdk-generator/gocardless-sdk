<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MandateSingleResourceResponse extends DTO
{
    public Mandate $mandates;
}
