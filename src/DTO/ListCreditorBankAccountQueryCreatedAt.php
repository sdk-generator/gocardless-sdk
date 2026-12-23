<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListCreditorBankAccountQueryCreatedAt extends DTO
{
    public string $gt;

    public string $gte;

    public string $lt;

    public string $lte;
}
