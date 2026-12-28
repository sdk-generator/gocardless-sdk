<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{OutboundPaymentImportMultiResourceResponse, OutboundPaymentImportSingleResourceResponse};
use \GoCardlessSDK\DTOs\OutboundPaymentImports\Post;
use \GoCardlessSDK\DTOs\OutboundPaymentImports\ByOutboundPaymentImportId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\OutboundPaymentImports\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\OutboundPaymentImports\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\OutboundPaymentImports\{
    Get as OutboundPaymentImportsGet, Post as OutboundPaymentImportsPost
};
use \GoCardlessSDK\Headers\OutboundPaymentImports\ByOutboundPaymentImportId\Get as ByOutboundPaymentImportIdGet;
use \GoCardlessSDK\Query\OutboundPaymentImports\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OutboundPaymentImportsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        OutboundPaymentImportsGet $headers = new OutboundPaymentImportsGet(),
        ?Connector $connector = null,
    ): OutboundPaymentImportMultiResourceResponse {
        /** @var OutboundPaymentImportMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/outbound_payment_imports',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => OutboundPaymentImportMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        OutboundPaymentImportsPost $headers = new OutboundPaymentImportsPost(),
        ?Connector $connector = null,
    ): OutboundPaymentImportSingleResourceResponse {
        /** @var OutboundPaymentImportSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/outbound_payment_imports',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => OutboundPaymentImportSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByOutboundPaymentImportId(
        string $outbound_payment_import_id,
        ByOutboundPaymentImportIdGet $headers = new ByOutboundPaymentImportIdGet(),
        ?Connector $connector = null,
    ): OutboundPaymentImportSingleResourceResponse {
        /** @var OutboundPaymentImportSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/outbound_payment_imports/{outbound_payment_import_id}',
            path: new UriParams(['outbound_payment_import_id' => $outbound_payment_import_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => OutboundPaymentImportSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
