<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions;

use \stdClass;
use \GoCardlessSDK\DTOs\BillingRequestMandateRequestConstraints;
use \GoCardlessSDK\Enums\{
    BillingRequestAuthorisationSource, BillingRequestFundsSettlement, BillingRequestMandateRequestVerify
};
use \SDKRuntime\Models\DTO;

final class MandateRequest extends DTO
{
    public BillingRequestAuthorisationSource $authorisation_source;

    public ?BillingRequestMandateRequestConstraints $constraints;

    public string $currency;

    public ?string $description;

    public BillingRequestFundsSettlement $funds_settlement;

    public stdClass $metadata;

    public ?string $reference;

    public ?string $scheme;

    public bool $sweeping;

    public BillingRequestMandateRequestVerify $verify;
}
