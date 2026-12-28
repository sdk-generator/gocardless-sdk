<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Enums\{MandateConsentParametersPeriodAlignment, MandatePeriod};
use \SDKRuntime\Models\DTO;

final class MandateConsentParameters extends DTO
{
    public string $currency;

    public ?string $end_date;

    public ?int $fixed_amount_per_payment;

    public string $id;

    public ?int $max_amount_per_payment;

    public ?int $max_amount_per_period;

    public ?int $max_payments_per_period;

    public MandatePeriod $period;

    public MandateConsentParametersPeriodAlignment $period_alignment;

    public string $scheme;

    public string $start_date;
}
