<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{MandateMultiResourceResponse, MandateSingleResourceResponse};
use \GoCardlessSDK\DTOs\Mandates\Post;
use \GoCardlessSDK\DTOs\Mandates\ByMandateId\Put;
use \GoCardlessSDK\DTOs\Mandates\ByMandateId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\Mandates\ByMandateId\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response404 as PutResponse404, Response422 as
    PutResponse422, Response500 as PutResponse500
};
use \GoCardlessSDK\DTOs\Mandates\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\Mandates\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\Mandates\{Get as MandatesGet, Post as MandatesPost};
use \GoCardlessSDK\Headers\Mandates\ByMandateId\{Get as ByMandateIdGet, Put as ByMandateIdPut};
use \GoCardlessSDK\Query\Mandates\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MandatesApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        MandatesGet $headers = new MandatesGet(),
        ?Connector $connector = null,
    ): MandateMultiResourceResponse {
        /** @var MandateMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/mandates',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => MandateMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        MandatesPost $headers = new MandatesPost(),
        ?Connector $connector = null,
    ): MandateSingleResourceResponse {
        /** @var MandateSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mandates',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => MandateSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByMandateId(
        string $mandate_id,
        ByMandateIdGet $headers = new ByMandateIdGet(),
        ?Connector $connector = null,
    ): MandateSingleResourceResponse {
        /** @var MandateSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/mandates/{mandate_id}',
            path: new UriParams(['mandate_id' => $mandate_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => MandateSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByMandateId(
        string $mandate_id,
        Put|null $body = null,
        ByMandateIdPut $headers = new ByMandateIdPut(),
        ?Connector $connector = null,
    ): MandateSingleResourceResponse {
        /** @var MandateSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/mandates/{mandate_id}',
            path: new UriParams(['mandate_id' => $mandate_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => MandateSingleResourceResponse::class, 400 => PutResponse400::class, 401 => PutResponse401::class, 404 => PutResponse404::class, 422 => PutResponse422::class, 500 => PutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
