<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreatePayerAuthorisationBody extends DTO
{
    public CreatePayerAuthorisationBodyPayerAuthorisations $payer_authorisations;
}
