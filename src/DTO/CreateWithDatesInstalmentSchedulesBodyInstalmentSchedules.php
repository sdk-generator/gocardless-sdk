<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Collections\CreateWithDatesInstalmentSchedulesBodyInstalmentSchedulesInstalments;
use \GoCardlessSDK\Enums\InstalmentScheduleCurrency;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateWithDatesInstalmentSchedulesBodyInstalmentSchedules extends DTO
{
    public string|int|null $app_fee;

    #[Required]
    public InstalmentScheduleCurrency $currency;

    #[Required]
    public CreateWithDatesInstalmentSchedulesBodyInstalmentSchedulesInstalments $instalments;

    #[Required]
    public CreateWithDatesInstalmentSchedulesBodyInstalmentSchedulesLinks $links;

    public stdClass $metadata;

    #[Required, Length(min: 1, max: 100)]
    public string $name;

    public ?string $payment_reference;

    public bool $retry_if_possible;

    #[Required]
    public string|int $total_amount;
}
