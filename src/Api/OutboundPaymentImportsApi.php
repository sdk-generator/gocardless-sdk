<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{OutboundPaymentImportMultiResourceResponse, OutboundPaymentImportSingleResourceResponse};
use \GoCardlessSDK\DTOs\OutboundPaymentImports\Post;
use \GoCardlessSDK\DTOs\OutboundPaymentImports\ByOutboundPaymentImportId\Get\{
    Response400 as Response4003, Response401 as Response4013, Response404 as Response4043, Response422 as Response4223,
    Response500 as Response5003
};
use \GoCardlessSDK\DTOs\OutboundPaymentImports\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\OutboundPaymentImports\Post\{
    Response400 as Response4002, Response401 as Response4012, Response404 as Response4042, Response422 as Response4222,
    Response500 as Response5002
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListOutboundPaymentImportQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OutboundPaymentImportsApi extends GoCardlessSDK
{
    public static function get(
        ?ListOutboundPaymentImportQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [201 => OutboundPaymentImportSingleResourceResponse::class, 400 => Response4002::class, 401 => Response4012::class, 404 => Response4042::class, 422 => Response4222::class, 500 => Response5002::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByOutboundPaymentImportId(
        string $outbound_payment_import_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => OutboundPaymentImportSingleResourceResponse::class, 400 => Response4003::class, 401 => Response4013::class, 404 => Response4043::class, 422 => Response4223::class, 500 => Response5003::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
