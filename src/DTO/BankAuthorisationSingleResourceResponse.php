<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BankAuthorisationSingleResourceResponse extends DTO
{
    public BankAuthorisation $bank_authorisations;
}
