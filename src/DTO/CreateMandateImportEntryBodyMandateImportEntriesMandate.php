<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\BillingRequestAuthorisationSource;
use \SDKRuntime\Models\DTO;

final class CreateMandateImportEntryBodyMandateImportEntriesMandate extends DTO
{
    public BillingRequestAuthorisationSource $authorisation_source;

    public stdClass $metadata;

    public ?string $reference;
}
