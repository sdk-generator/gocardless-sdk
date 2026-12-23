<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithDates\Post;

use \stdClass;
use \GoCardlessSDK\Collections\CreateWithDatesInstalmentSchedulesBodyInstalmentSchedulesInstalments;
use \GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithDates\Post\InstalmentSchedules\Links;
use \GoCardlessSDK\Enums\InstalmentScheduleCurrency;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InstalmentSchedules extends DTO
{
    public string|int|null $app_fee;

    #[Required]
    public InstalmentScheduleCurrency $currency;

    #[Required]
    public CreateWithDatesInstalmentSchedulesBodyInstalmentSchedulesInstalments $instalments;

    #[Required]
    public Links $links;

    public stdClass $metadata;

    #[Required, Length(min: 1, max: 100)]
    public string $name;

    public ?string $payment_reference;

    public bool $retry_if_possible;

    #[Required]
    public string|int $total_amount;
}
