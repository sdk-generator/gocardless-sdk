<?php

declare(strict_types=1);

namespace GoCardlessSDK\Resources;

final class OutboundPaymentImportEntries extends \GoCardlessSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/outbound_payment_import_entries',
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
        'responseType' => '\\GoCardlessSDK\\DTOs\\OutboundPayment\\ImportEntryMultiResource\\Response',
    ];

    /**
     * List outbound payment import entries
     *
     * Returns a [cursor-paginated](https://docs.gocardless.com/docs/api-reference/data-conventions#cursor-pagination) list of the entries for a given outbound payment import.
     */
    public function get(?\GoCardlessSDK\Params\Query\OutboundPaymentImportEntries\Get $query = null, ?\GoCardlessSDK\Headers\OutboundPaymentImportEntries\Get $headers = null): \GoCardlessSDK\DTOs\OutboundPayment\ImportEntryMultiResource\Response
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        if ($headers === null) {
            throw new \InvalidArgumentException('Required header parameters are absent.');
        }
        /** @var \GoCardlessSDK\DTOs\OutboundPayment\ImportEntryMultiResource\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query, headers: $headers);
        return $result;
    }
}
