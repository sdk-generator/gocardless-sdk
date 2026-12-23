<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\InstalmentSchedulePayments;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InstalmentScheduleLinks extends DTO
{
    #[Required]
    public string $customer;

    #[Required]
    public string $mandate;

    public InstalmentSchedulePayments $payments;
}
