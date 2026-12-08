<?php

declare(strict_types=1);

namespace GoCardlessSDK\Resources\OutboundPayments;

final class Stats extends \GoCardlessSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/outbound_payments/stats',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'errors' => [
            400 => '\\GoCardlessSDK\\Responses\\Errors\\Status400Response',
            401 => '\\GoCardlessSDK\\Responses\\Errors\\Status401Response',
            404 => '\\GoCardlessSDK\\Responses\\Errors\\Status404Response',
            422 => '\\GoCardlessSDK\\Responses\\Errors\\Status422Response',
            500 => '\\GoCardlessSDK\\Responses\\Errors\\Status500Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status400Response',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status401Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
            ],
            422 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status422Response',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status500Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\GoCardlessSDK\\DTOs\\OutboundPayment\\Stats\\Response',
    ];

    /**
     * Outbound payment statistics
     *
     * Retrieve aggregate statistics on outbound payments.
     */
    public function get(?\GoCardlessSDK\Headers\OutboundPayments\Stats\Get $headers = null): \GoCardlessSDK\DTOs\OutboundPayment\Stats\Response
    {
        if ($headers === null) {
            throw new \InvalidArgumentException('Required header parameters are absent.');
        }
        /** @var \GoCardlessSDK\DTOs\OutboundPayment\Stats\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), headers: $headers);
        return $result;
    }
}
