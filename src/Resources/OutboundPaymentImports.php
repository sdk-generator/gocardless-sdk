<?php

declare(strict_types=1);

namespace GoCardlessSDK\Resources;

final class OutboundPaymentImports extends \GoCardlessSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/outbound_payment_imports',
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
        'responseType' => '\\GoCardlessSDK\\DTOs\\OutboundPayment\\ImportMultiResource\\Response',
    ];

    /**
     * List outbound payment imports
     *
     * Returns a [cursor-paginated](https://docs.gocardless.com/docs/api-reference/data-conventions#cursor-pagination) list of your outbound payment imports.
     */
    public function get(?\GoCardlessSDK\Params\Query\OutboundPaymentImports\Get $query = null, ?\GoCardlessSDK\Headers\OutboundPaymentImports\Get $headers = null): \GoCardlessSDK\DTOs\OutboundPayment\ImportMultiResource\Response
    {
        if ($headers === null) {
            throw new \InvalidArgumentException('Required header parameters are absent.');
        }
        /** @var \GoCardlessSDK\DTOs\OutboundPayment\ImportMultiResource\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query, headers: $headers);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/outbound_payment_imports',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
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
        'responseType' => '\\GoCardlessSDK\\DTOs\\OutboundPayment\\ImportSingleResource\\Response',
        'requestBody' => [
            'type' => '\\GoCardlessSDK\\DTOs\\OutboundPaymentImports\\Post',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Create an outbound payment import
     */
    public function post(\GoCardlessSDK\DTOs\OutboundPaymentImports\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\GoCardlessSDK\Headers\OutboundPaymentImports\Post $headers = null): \GoCardlessSDK\DTOs\OutboundPayment\ImportSingleResource\Response
    {
        if ($headers === null) {
            throw new \InvalidArgumentException('Required header parameters are absent.');
        }
        /** @var \GoCardlessSDK\DTOs\OutboundPayment\ImportSingleResource\Response $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body, headers: $headers);
        return $result;
    }

    private const array GET_BY_OUTBOUND_PAYMENT_IMPORT_ID = [
        'method' => 'GET',
        'path' => '/outbound_payment_imports/{outbound_payment_import_id}',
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
        'responseType' => '\\GoCardlessSDK\\DTOs\\OutboundPayment\\ImportSingleResource\\Response',
    ];

    /**
     * Get an outbound payment import
     *
     * Returns a single outbound payment import.
     */
    public function getByOutboundPaymentImportId(string $outbound_payment_import_id, ?\GoCardlessSDK\Headers\OutboundPaymentImports\ByOutboundPaymentImportId\Get $headers = null): \GoCardlessSDK\DTOs\OutboundPayment\ImportSingleResource\Response
    {
        if ($headers === null) {
            throw new \InvalidArgumentException('Required header parameters are absent.');
        }
        /** @var \GoCardlessSDK\DTOs\OutboundPayment\ImportSingleResource\Response $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_OUTBOUND_PAYMENT_IMPORT_ID), path: ['outbound_payment_import_id' => $outbound_payment_import_id], headers: $headers);
        return $result;
    }
}
