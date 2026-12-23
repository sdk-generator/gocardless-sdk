<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VerificationDetailDirector extends DTO
{
    #[Required]
    public string $city;

    #[Required]
    public string $country_code;

    #[Required]
    public string $date_of_birth;

    #[Required]
    public string $family_name;

    #[Required]
    public string $given_name;

    #[Required]
    public string $postal_code;

    #[Required]
    public string $street;
}
