<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateBankDetailsLookupBodyBankDetailsLookups extends DTO
{
    public ?string $account_holder_name;

    public ?string $account_number;

    public ?string $bank_code;

    public ?string $branch_code;

    public ?string $country_code;

    public ?string $iban;
}
