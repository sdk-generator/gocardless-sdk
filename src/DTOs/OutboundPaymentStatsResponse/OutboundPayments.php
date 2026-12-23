<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPaymentStatsResponse;

use \SDKRuntime\Models\DTO;

final class OutboundPayments extends DTO
{
    public int $executing_amount;

    public int $executing_count;

    public int $pending_approval_amount;

    public int $pending_approval_count;

    public int $scheduled_amount;

    public int $scheduled_count;
}
