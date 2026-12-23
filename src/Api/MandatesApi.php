<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateMandateBody, CreateMandateResponse400, CreateMandateResponse401, CreateMandateResponse404,
    CreateMandateResponse422, CreateMandateResponse500, GetMandatesResponse400, GetMandatesResponse401,
    GetMandatesResponse404, GetMandatesResponse422, GetMandatesResponse500, ListMandateResponse400,
    ListMandateResponse401, ListMandateResponse404, ListMandateResponse422, ListMandateResponse500,
    MandateMultiResourceResponse, MandateSingleResourceResponse, UpdateMandatesBody, UpdateMandatesResponse400,
    UpdateMandatesResponse401, UpdateMandatesResponse404, UpdateMandatesResponse422, UpdateMandatesResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListMandateQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MandatesApi extends GoCardlessSDK
{
    public static function get(
        ?ListMandateQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => MandateMultiResourceResponse::class, 400 => ListMandateResponse400::class, 401 => ListMandateResponse401::class, 404 => ListMandateResponse404::class, 422 => ListMandateResponse422::class, 500 => ListMandateResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateMandateBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [201 => MandateSingleResourceResponse::class, 400 => CreateMandateResponse400::class, 401 => CreateMandateResponse401::class, 404 => CreateMandateResponse404::class, 422 => CreateMandateResponse422::class, 500 => CreateMandateResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByMandateId(
        string $mandate_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => MandateSingleResourceResponse::class, 400 => GetMandatesResponse400::class, 401 => GetMandatesResponse401::class, 404 => GetMandatesResponse404::class, 422 => GetMandatesResponse422::class, 500 => GetMandatesResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByMandateId(
        string $mandate_id,
        UpdateMandatesBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => MandateSingleResourceResponse::class, 400 => UpdateMandatesResponse400::class, 401 => UpdateMandatesResponse401::class, 404 => UpdateMandatesResponse404::class, 422 => UpdateMandatesResponse422::class, 500 => UpdateMandatesResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
