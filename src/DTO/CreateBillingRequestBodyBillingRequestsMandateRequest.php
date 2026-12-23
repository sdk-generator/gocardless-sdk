<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\{
    BillingRequestAuthorisationSource, BillingRequestFundsSettlement, BillingRequestMandateRequestVerify
};
use \SDKRuntime\Models\DTO;

final class CreateBillingRequestBodyBillingRequestsMandateRequest extends DTO
{
    public BillingRequestAuthorisationSource $authorisation_source;

    public ?string $consent_type;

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
