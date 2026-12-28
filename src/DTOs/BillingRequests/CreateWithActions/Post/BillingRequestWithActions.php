<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post;

use \stdClass;
use \GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions\{
    Actions, Links, MandateRequest, PaymentRequest
};
use \GoCardlessSDK\Enums\{BillingRequestPaymentContextCode, BillingRequestPurposeCode};
use \SDKRuntime\Models\DTO;

final class BillingRequestWithActions extends DTO
{
    public Actions $actions;

    public bool $fallback_enabled;

    public Links $links;

    public MandateRequest $mandate_request;

    public stdClass $metadata;

    public BillingRequestPaymentContextCode $payment_context_code;

    public string $payment_purpose_code;

    public PaymentRequest $payment_request;

    public BillingRequestPurposeCode $purpose_code;
}
