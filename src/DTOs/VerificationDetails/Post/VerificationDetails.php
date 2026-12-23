<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\VerificationDetails\Post;

use \GoCardlessSDK\Collections\VerificationDetailDirectors;
use \GoCardlessSDK\DTOs\VerificationDetails\Post\VerificationDetails\Links;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VerificationDetails extends DTO
{
    #[Required]
    public string $address_line1;

    public ?string $address_line2;

    public ?string $address_line3;

    #[Required]
    public string $city;

    #[Required]
    public string $company_number;

    #[Required]
    public string $description;

    #[Required]
    public VerificationDetailDirectors $directors;

    #[Required]
    public Links $links;

    #[Required]
    public string $name;

    #[Required]
    public string $postal_code;
}
