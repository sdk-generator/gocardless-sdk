<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BankAuthorisationSingleResourceResponse extends DTO
{
    public BankAuthorisation $bank_authorisations;
}
