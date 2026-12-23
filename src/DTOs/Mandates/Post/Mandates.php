<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Mandates\Post;

use \stdClass;
use \GoCardlessSDK\DTOs\Mandates\Post\Mandates\Links;
use \GoCardlessSDK\Enums\MandateAuthorisationSource;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Mandates extends DTO
{
    public MandateAuthorisationSource $authorisation_source;

    #[Required]
    public Links $links;

    public stdClass $metadata;

    public ?string $payer_ip_address;

    public ?string $reference;

    public ?string $scheme;
}
