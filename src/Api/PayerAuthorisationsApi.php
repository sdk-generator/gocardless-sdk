<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\PayerAuthorisationSingleResourceResponse;
use \GoCardlessSDK\DTOs\PayerAuthorisations\Post;
use \GoCardlessSDK\DTOs\PayerAuthorisations\ByPayerAuthorisationId\Put;
use \GoCardlessSDK\DTOs\PayerAuthorisations\ByPayerAuthorisationId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\PayerAuthorisations\ByPayerAuthorisationId\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response404 as PutResponse404, Response422 as
    PutResponse422, Response500 as PutResponse500
};
use \GoCardlessSDK\DTOs\PayerAuthorisations\Post\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\PayerAuthorisations\Post as PayerAuthorisationsPost;
use \GoCardlessSDK\Headers\PayerAuthorisations\ByPayerAuthorisationId\{Get, Put as ByPayerAuthorisationIdPut};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PayerAuthorisationsApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        PayerAuthorisationsPost $headers = new PayerAuthorisationsPost(),
        ?Connector $connector = null,
    ): PayerAuthorisationSingleResourceResponse {
        /** @var PayerAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/payer_authorisations',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => PayerAuthorisationSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByPayerAuthorisationId(
        string $payer_authorisation_id,
        Get $headers = new Get(),
        ?Connector $connector = null,
    ): PayerAuthorisationSingleResourceResponse {
        /** @var PayerAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payer_authorisations/{payer_authorisation_id}',
            path: new UriParams(['payer_authorisation_id' => $payer_authorisation_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PayerAuthorisationSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByPayerAuthorisationId(
        string $payer_authorisation_id,
        Put|null $body = null,
        ByPayerAuthorisationIdPut $headers = new ByPayerAuthorisationIdPut(),
        ?Connector $connector = null,
    ): PayerAuthorisationSingleResourceResponse {
        /** @var PayerAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/payer_authorisations/{payer_authorisation_id}',
            path: new UriParams(['payer_authorisation_id' => $payer_authorisation_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PayerAuthorisationSingleResourceResponse::class, 400 => PutResponse400::class, 401 => PutResponse401::class, 404 => PutResponse404::class, 422 => PutResponse422::class, 500 => PutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
