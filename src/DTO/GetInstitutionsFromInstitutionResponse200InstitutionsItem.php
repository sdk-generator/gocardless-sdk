<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\InstitutionStatus;
use \SDKRuntime\Models\DTO;

final class GetInstitutionsFromInstitutionResponse200InstitutionsItem extends DTO
{
    public bool $autocompletes_collect_bank_account;

    public string $country_code;

    public string $icon_url;

    public string $id;

    public string $logo_url;

    public string $name;

    public InstitutionStatus $status;
}
