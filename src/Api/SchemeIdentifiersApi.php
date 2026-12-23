<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateSchemeIdentifierBody, CreateSchemeIdentifierResponse400, CreateSchemeIdentifierResponse401,
    CreateSchemeIdentifierResponse404, CreateSchemeIdentifierResponse422, CreateSchemeIdentifierResponse500,
    GetSchemeIdentifiersResponse400, GetSchemeIdentifiersResponse401, GetSchemeIdentifiersResponse404,
    GetSchemeIdentifiersResponse422, GetSchemeIdentifiersResponse500, ListSchemeIdentifierResponse400,
    ListSchemeIdentifierResponse401, ListSchemeIdentifierResponse404, ListSchemeIdentifierResponse422,
    ListSchemeIdentifierResponse500, SchemeIdentifierMultiResourceResponse, SchemeIdentifierSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListSchemeIdentifierQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SchemeIdentifiersApi extends GoCardlessSDK
{
    public static function get(
        ?ListSchemeIdentifierQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): SchemeIdentifierMultiResourceResponse {
        /** @var SchemeIdentifierMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/scheme_identifiers',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => SchemeIdentifierMultiResourceResponse::class, 400 => ListSchemeIdentifierResponse400::class, 401 => ListSchemeIdentifierResponse401::class, 404 => ListSchemeIdentifierResponse404::class, 422 => ListSchemeIdentifierResponse422::class, 500 => ListSchemeIdentifierResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateSchemeIdentifierBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): SchemeIdentifierSingleResourceResponse {
        /** @var SchemeIdentifierSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/scheme_identifiers',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => SchemeIdentifierSingleResourceResponse::class, 400 => CreateSchemeIdentifierResponse400::class, 401 => CreateSchemeIdentifierResponse401::class, 404 => CreateSchemeIdentifierResponse404::class, 422 => CreateSchemeIdentifierResponse422::class, 500 => CreateSchemeIdentifierResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySchemeIdentifierId(
        string $scheme_identifier_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): SchemeIdentifierSingleResourceResponse {
        /** @var SchemeIdentifierSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/scheme_identifiers/{scheme_identifier_id}',
            path: new UriParams(['scheme_identifier_id' => $scheme_identifier_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => SchemeIdentifierSingleResourceResponse::class, 400 => GetSchemeIdentifiersResponse400::class, 401 => GetSchemeIdentifiersResponse401::class, 404 => GetSchemeIdentifiersResponse404::class, 422 => GetSchemeIdentifiersResponse422::class, 500 => GetSchemeIdentifiersResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
