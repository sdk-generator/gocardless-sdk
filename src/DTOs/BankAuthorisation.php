<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\BankAuthorisationAuthorisationType;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class BankAuthorisation extends DTO
{
    public BankAuthorisationAuthorisationType $authorisation_type;

    public ?string $authorised_at;

    public string $created_at;

    public string $expires_at;

    #[Required]
    public string $id;

    public ?string $last_visited_at;

    public BankAuthorisationLinks $links;

    public ?string $qr_code_url;

    public string $redirect_uri;

    public ?string $url;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
