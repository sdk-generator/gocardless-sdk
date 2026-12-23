<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateCreditorBody, CreateCreditorResponse400, CreateCreditorResponse401, CreateCreditorResponse404,
    CreateCreditorResponse422, CreateCreditorResponse500, CreditorMultiResourceResponse, CreditorSingleResourceResponse,
    GetCreditorsResponse400, GetCreditorsResponse401, GetCreditorsResponse404, GetCreditorsResponse422,
    GetCreditorsResponse500, ListCreditorResponse400, ListCreditorResponse401, ListCreditorResponse404,
    ListCreditorResponse422, ListCreditorResponse500, UpdateCreditorsBody, UpdateCreditorsResponse400,
    UpdateCreditorsResponse401, UpdateCreditorsResponse404, UpdateCreditorsResponse422, UpdateCreditorsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListCreditorQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CreditorsApi extends GoCardlessSDK
{
    public static function get(
        ?ListCreditorQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => CreditorMultiResourceResponse::class, 400 => ListCreditorResponse400::class, 401 => ListCreditorResponse401::class, 404 => ListCreditorResponse404::class, 422 => ListCreditorResponse422::class, 500 => ListCreditorResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateCreditorBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [201 => CreditorSingleResourceResponse::class, 400 => CreateCreditorResponse400::class, 401 => CreateCreditorResponse401::class, 404 => CreateCreditorResponse404::class, 422 => CreateCreditorResponse422::class, 500 => CreateCreditorResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCreditorId(
        string $creditor_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => CreditorSingleResourceResponse::class, 400 => GetCreditorsResponse400::class, 401 => GetCreditorsResponse401::class, 404 => GetCreditorsResponse404::class, 422 => GetCreditorsResponse422::class, 500 => GetCreditorsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByCreditorId(
        string $creditor_id,
        UpdateCreditorsBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => CreditorSingleResourceResponse::class, 400 => UpdateCreditorsResponse400::class, 401 => UpdateCreditorsResponse401::class, 404 => UpdateCreditorsResponse404::class, 422 => UpdateCreditorsResponse422::class, 500 => UpdateCreditorsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
