<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{CreditorMultiResourceResponse, CreditorSingleResourceResponse};
use \GoCardlessSDK\DTOs\Creditors\Post;
use \GoCardlessSDK\DTOs\Creditors\ByCreditorId\Put;
use \GoCardlessSDK\DTOs\Creditors\ByCreditorId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\Creditors\ByCreditorId\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response404 as PutResponse404, Response422 as
    PutResponse422, Response500 as PutResponse500
};
use \GoCardlessSDK\DTOs\Creditors\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\Creditors\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\Creditors\{Get as CreditorsGet, Post as CreditorsPost};
use \GoCardlessSDK\Headers\Creditors\ByCreditorId\{Get as ByCreditorIdGet, Put as ByCreditorIdPut};
use \GoCardlessSDK\Query\Creditors\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CreditorsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        CreditorsGet $headers = new CreditorsGet(),
        ?Connector $connector = null,
    ): CreditorMultiResourceResponse {
        /** @var CreditorMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/creditors',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CreditorMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        CreditorsPost $headers = new CreditorsPost(),
        ?Connector $connector = null,
    ): CreditorSingleResourceResponse {
        /** @var CreditorSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/creditors',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => CreditorSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCreditorId(
        string $creditor_id,
        ByCreditorIdGet $headers = new ByCreditorIdGet(),
        ?Connector $connector = null,
    ): CreditorSingleResourceResponse {
        /** @var CreditorSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/creditors/{creditor_id}',
            path: new UriParams(['creditor_id' => $creditor_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CreditorSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByCreditorId(
        string $creditor_id,
        Put|null $body = null,
        ByCreditorIdPut $headers = new ByCreditorIdPut(),
        ?Connector $connector = null,
    ): CreditorSingleResourceResponse {
        /** @var CreditorSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/creditors/{creditor_id}',
            path: new UriParams(['creditor_id' => $creditor_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CreditorSingleResourceResponse::class, 400 => PutResponse400::class, 401 => PutResponse401::class, 404 => PutResponse404::class, 422 => PutResponse422::class, 500 => PutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
