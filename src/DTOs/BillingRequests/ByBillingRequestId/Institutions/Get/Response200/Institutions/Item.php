<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Institutions\Get\Response200\Institutions;

use \GoCardlessSDK\Enums\InstitutionStatus;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public bool $autocompletes_collect_bank_account;

    public string $country_code;

    public string $icon_url;

    public string $id;

    public string $logo_url;

    public string $name;

    public InstitutionStatus $status;
}
