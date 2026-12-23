<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ReinstateMandateBody extends DTO
{
    public ReinstateMandateBodyMandates $mandates;
}
