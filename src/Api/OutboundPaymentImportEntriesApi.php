<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\OutboundPaymentImportEntryMultiResourceResponse;
use \GoCardlessSDK\DTOs\OutboundPaymentImportEntries\Get\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\OutboundPaymentImportEntries\Get as OutboundPaymentImportEntriesGet;
use \GoCardlessSDK\Query\OutboundPaymentImportEntries\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class OutboundPaymentImportEntriesApi extends GoCardlessSDK
{
    public static function get(
        Get $query,
        OutboundPaymentImportEntriesGet $headers = new OutboundPaymentImportEntriesGet(),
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
            responses: [200 => OutboundPaymentImportEntryMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
