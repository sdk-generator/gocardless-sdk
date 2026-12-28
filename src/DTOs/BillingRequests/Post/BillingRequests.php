<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\Post;

use \stdClass;
use \GoCardlessSDK\DTOs\BillingRequests\Post\BillingRequests\{
    AccountInformationRequest, InstalmentScheduleRequest, Links, MandateRequest, PaymentRequest, SubscriptionRequest
};
use \GoCardlessSDK\Enums\{BillingRequestPaymentContextCode, BillingRequestPurposeCode};
use \SDKRuntime\Models\DTO;

final class BillingRequests extends DTO
{
    public AccountInformationRequest $account_information_request;

    public bool $fallback_enabled;

    public InstalmentScheduleRequest $instalment_schedule_request;

    public Links $links;

    public MandateRequest $mandate_request;

    public stdClass $metadata;

    public BillingRequestPaymentContextCode $payment_context_code;

    public string $payment_purpose_code;

    public PaymentRequest $payment_request;

    public BillingRequestPurposeCode $purpose_code;

    public SubscriptionRequest $subscription_request;
}
