<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\{BillingRequestActions, ValueMap};
use \GoCardlessSDK\Enums\{BillingRequestPaymentContextCode, BillingRequestPurposeCode, BillingRequestStatus};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class BillingRequest extends DTO
{
    public ?BillingRequestAccountInformationRequest $account_information_request;

    public BillingRequestActions $actions;

    public string $created_at;

    public bool $fallback_enabled;

    public bool $fallback_occurred;

    #[Required]
    public string $id;

    public ?BillingRequestInstalmentScheduleRequest $instalment_schedule_request;

    public BillingRequestLinks $links;

    public ?BillingRequestMandateRequest $mandate_request;

    public ?stdClass $metadata;

    public BillingRequestPaymentContextCode $payment_context_code;

    public string $payment_purpose_code;

    public ?BillingRequestPaymentRequest $payment_request;

    public BillingRequestPurposeCode $purpose_code;

    public BillingRequestResources $resources;

    public BillingRequestStatus $status;

    public ?BillingRequestSubscriptionRequest $subscription_request;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
