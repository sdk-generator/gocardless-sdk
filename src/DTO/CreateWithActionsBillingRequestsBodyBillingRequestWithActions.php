<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\{BillingRequestPaymentContextCode, BillingRequestPurposeCode};
use \SDKRuntime\Models\DTO;

final class CreateWithActionsBillingRequestsBodyBillingRequestWithActions extends DTO
{
    public CreateWithActionsBillingRequestsBodyBillingRequestWithActionsActions $actions;

    public bool $fallback_enabled;

    public CreateWithActionsBillingRequestsBodyBillingRequestWithActionsLinks $links;

    public CreateWithActionsBillingRequestsBodyBillingRequestWithActionsMandateRequest $mandate_request;

    public stdClass $metadata;

    public BillingRequestPaymentContextCode $payment_context_code;

    public string $payment_purpose_code;

    public CreateWithActionsBillingRequestsBodyBillingRequestWithActionsPaymentRequest $payment_request;

    public BillingRequestPurposeCode $purpose_code;
}
