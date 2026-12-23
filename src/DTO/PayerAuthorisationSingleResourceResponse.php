<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PayerAuthorisationSingleResourceResponse extends DTO
{
    public PayerAuthorisation $payer_authorisations;
}
