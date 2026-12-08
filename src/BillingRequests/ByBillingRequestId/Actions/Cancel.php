<?php

declare(strict_types=1);

namespace GoCardlessSDK\BillingRequests\ByBillingRequestId\Actions;

final class Cancel extends \GoCardlessSDK\GoCardlessAPISDK
{
    /** POST /billing_requests/{billing_request_id}/actions/cancel [operationId: cancel_billing_request] */
    /**
     * Cancel a Billing Request
     *
     * Immediately cancels a billing request, causing all billing request flows
     * to expire.
     */
    public static function post(string $billing_request_id, \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\Cancel\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\GoCardlessSDK\Headers\BillingRequests\ByBillingRequestId\Actions\Cancel\Post $headers = null): \GoCardlessSDK\DTOs\BillingRequest\SingleResource\Response
    {
        return self::client()->resource(\GoCardlessSDK\Resources\BillingRequests\ByBillingRequestId\Actions\Cancel::class)->post($billing_request_id, $body, $headers);
    }
}
