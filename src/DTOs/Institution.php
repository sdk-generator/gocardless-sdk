<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\{InstitutionRoles, ValueMap};
use \GoCardlessSDK\Enums\InstitutionStatus;
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class Institution extends DTO
{
    public string $country_code;

    public string $icon_url;

    public string $id;

    public ?InstitutionLimits $limits;

    public string $logo_url;

    public string $name;

    public InstitutionRoles $roles;

    public InstitutionStatus $status;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
