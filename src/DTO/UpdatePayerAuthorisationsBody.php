<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdatePayerAuthorisationsBody extends DTO
{
    public UpdatePayerAuthorisationsBodyPayerAuthorisations $payer_authorisations;
}
