<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\BillingRequestMandateRequestConstraintsPeriodicLimits;
use \SDKRuntime\Models\DTO;

final class BillingRequestMandateRequestConstraints extends DTO
{
    public ?string $end_date;

    public int $max_amount_per_payment;

    public string $payment_method;

    public BillingRequestMandateRequestConstraintsPeriodicLimits $periodic_limits;

    public ?string $start_date;
}
