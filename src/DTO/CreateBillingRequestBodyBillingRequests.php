<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\{BillingRequestPaymentContextCode, BillingRequestPurposeCode};
use \SDKRuntime\Models\DTO;

final class CreateBillingRequestBodyBillingRequests extends DTO
{
    public CreateBillingRequestBodyBillingRequestsAccountInformationRequest $account_information_request;

    public bool $fallback_enabled;

    public CreateBillingRequestBodyBillingRequestsInstalmentScheduleRequest $instalment_schedule_request;

    public CreateBillingRequestBodyBillingRequestsLinks $links;

    public CreateBillingRequestBodyBillingRequestsMandateRequest $mandate_request;

    public stdClass $metadata;

    public BillingRequestPaymentContextCode $payment_context_code;

    public string $payment_purpose_code;

    public CreateBillingRequestBodyBillingRequestsPaymentRequest $payment_request;

    public BillingRequestPurposeCode $purpose_code;

    public CreateBillingRequestBodyBillingRequestsSubscriptionRequest $subscription_request;
}
