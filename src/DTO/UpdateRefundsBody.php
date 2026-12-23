<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateRefundsBody extends DTO
{
    public UpdateRefundsBodyRefunds $refunds;
}
