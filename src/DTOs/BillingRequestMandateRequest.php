<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Enums\{
    BillingRequestAuthorisationSource, BillingRequestFundsSettlement, BillingRequestMandateRequestVerify
};
use \SDKRuntime\Models\DTO;

final class BillingRequestMandateRequest extends DTO
{
    public BillingRequestAuthorisationSource $authorisation_source;

    public ?string $consent_type;

    public ?BillingRequestMandateRequestConstraints $constraints;

    public string $currency;

    public ?string $description;

    public BillingRequestFundsSettlement $funds_settlement;

    public BillingRequestMandateRequestLinks $links;

    public stdClass $metadata;

    public bool $payer_requested_dual_signature;

    public ?string $scheme;

    public bool $sweeping;

    public BillingRequestMandateRequestVerify $verify;
}
