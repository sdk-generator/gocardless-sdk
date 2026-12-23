<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{
    MandateAuthorisationSource, MandateConsentType, MandateFundsSettlement, MandateMandateType, MandateStatus
};
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class Mandate extends DTO
{
    public MandateAuthorisationSource $authorisation_source;

    public ?MandateConsentParameters $consent_parameters;

    public ?MandateConsentType $consent_type;

    public string $created_at;

    public MandateFundsSettlement $funds_settlement;

    public string $id;

    public MandateLinks $links;

    public ?MandateMandateType $mandate_type;

    public stdClass $metadata;

    public ?string $next_possible_charge_date;

    public ?string $next_possible_standard_ach_charge_date;

    public bool $payments_require_approval;

    public ?string $reference;

    public ?string $scheme;

    public MandateStatus $status;

    public ?string $verified_at;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
