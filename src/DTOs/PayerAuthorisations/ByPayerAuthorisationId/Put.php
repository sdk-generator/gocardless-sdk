<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\PayerAuthorisations\ByPayerAuthorisationId;

use \GoCardlessSDK\DTOs\PayerAuthorisations\ByPayerAuthorisationId\Put\PayerAuthorisations;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public PayerAuthorisations $payer_authorisations;
}
