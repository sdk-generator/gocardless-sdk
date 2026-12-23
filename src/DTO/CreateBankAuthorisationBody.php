<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateBankAuthorisationBody extends DTO
{
    public CreateBankAuthorisationBodyBankAuthorisations $bank_authorisations;
}
