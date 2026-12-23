<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentLinks extends DTO
{
    public string $creditor;

    public string $instalment_schedule;

    public string $mandate;

    public string $payout;

    public string $subscription;
}
