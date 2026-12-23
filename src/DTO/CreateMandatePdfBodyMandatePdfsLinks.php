<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateMandatePdfBodyMandatePdfsLinks extends DTO
{
    public string $creditor;

    public string $mandate;
}
