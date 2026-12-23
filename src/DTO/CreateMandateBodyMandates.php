<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\MandateAuthorisationSource;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateMandateBodyMandates extends DTO
{
    public MandateAuthorisationSource $authorisation_source;

    #[Required]
    public CreateMandateBodyMandatesLinks $links;

    public stdClass $metadata;

    public ?string $payer_ip_address;

    public ?string $reference;

    public ?string $scheme;
}
