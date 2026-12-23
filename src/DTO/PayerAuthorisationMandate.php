<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\BankDetailsLookupScheme;
use \SDKRuntime\Models\DTO;

final class PayerAuthorisationMandate extends DTO
{
    public stdClass $metadata;

    public ?string $payer_ip_address;

    public ?string $reference;

    public ?BankDetailsLookupScheme $scheme;
}
