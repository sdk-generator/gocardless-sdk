<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestMultiResourceResponse\BillingRequests;

use \stdClass;
use \GoCardlessSDK\DTOs\{
    BillingRequestAccountInformationRequest, BillingRequestInstalmentScheduleRequest, BillingRequestLinks,
    BillingRequestMandateRequest, BillingRequestPaymentRequest, BillingRequestSubscriptionRequest
};
use \GoCardlessSDK\Enums\BillingRequestStatus;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ?BillingRequestAccountInformationRequest $account_information_request;

    public string $created_at;

    public string $id;

    public ?BillingRequestInstalmentScheduleRequest $instalment_schedule_request;

    public BillingRequestLinks $links;

    public ?BillingRequestMandateRequest $mandate_request;

    public ?stdClass $metadata;

    public ?BillingRequestPaymentRequest $payment_request;

    public BillingRequestStatus $status;

    public ?BillingRequestSubscriptionRequest $subscription_request;
}
