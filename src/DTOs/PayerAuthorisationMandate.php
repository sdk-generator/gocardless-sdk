<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Enums\PayerAuthorisationMandateScheme;
use \SDKRuntime\Models\DTO;

final class PayerAuthorisationMandate extends DTO
{
    public stdClass $metadata;

    public ?string $payer_ip_address;

    public ?string $reference;

    public ?PayerAuthorisationMandateScheme $scheme;
}
