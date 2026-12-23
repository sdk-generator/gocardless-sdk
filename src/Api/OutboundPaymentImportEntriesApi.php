<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    ListOutboundPaymentImportEntryResponse400, ListOutboundPaymentImportEntryResponse401,
    ListOutboundPaymentImportEntryResponse404, ListOutboundPaymentImportEntryResponse422,
    ListOutboundPaymentImportEntryResponse500, OutboundPaymentImportEntryMultiResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListOutboundPaymentImportEntryQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class OutboundPaymentImportEntriesApi extends GoCardlessSDK
{
    public static function get(
        ListOutboundPaymentImportEntryQuery $query,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentImportEntryMultiResourceResponse {
        /** @var OutboundPaymentImportEntryMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/outbound_payment_import_entries',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => OutboundPaymentImportEntryMultiResourceResponse::class, 400 => ListOutboundPaymentImportEntryResponse400::class, 401 => ListOutboundPaymentImportEntryResponse401::class, 404 => ListOutboundPaymentImportEntryResponse404::class, 422 => ListOutboundPaymentImportEntryResponse422::class, 500 => ListOutboundPaymentImportEntryResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
