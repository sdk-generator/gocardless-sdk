<?php

declare(strict_types=1);

namespace GoCardlessSDK;

final class BillingRequestFlows extends \GoCardlessSDK\GoCardlessAPISDK
{
    /** POST /billing_request_flows [operationId: create_billing_request_flow] */
    /**
     * Create a Billing Request Flow
     *
     * Creates a new billing request flow.
     */
    public static function post(\GoCardlessSDK\DTOs\BillingRequestFlows\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\GoCardlessSDK\Headers\BillingRequestFlows\Post $headers = null): \GoCardlessSDK\DTOs\BillingRequest\FlowSingleResource\Response
    {
        return self::client()->resource(\GoCardlessSDK\Resources\BillingRequestFlows::class)->post($body, $headers);
    }
}
