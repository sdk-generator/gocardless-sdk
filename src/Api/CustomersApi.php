<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateCustomerBody, CreateCustomerResponse400, CreateCustomerResponse401, CreateCustomerResponse404,
    CreateCustomerResponse422, CreateCustomerResponse500, CustomerMultiResourceResponse, CustomerSingleResourceResponse,
    DeleteCustomersBody, DeleteCustomersResponse400, DeleteCustomersResponse401, DeleteCustomersResponse404,
    DeleteCustomersResponse422, DeleteCustomersResponse500, GetCustomersResponse400, GetCustomersResponse401,
    GetCustomersResponse404, GetCustomersResponse422, GetCustomersResponse500, ListCustomerResponse400,
    ListCustomerResponse401, ListCustomerResponse404, ListCustomerResponse422, ListCustomerResponse500,
    UpdateCustomersBody, UpdateCustomersResponse400, UpdateCustomersResponse401, UpdateCustomersResponse404,
    UpdateCustomersResponse422, UpdateCustomersResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListCustomerQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomersApi extends GoCardlessSDK
{
    public static function get(
        ?ListCustomerQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CustomerMultiResourceResponse {
        /** @var CustomerMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/customers',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CustomerMultiResourceResponse::class, 400 => ListCustomerResponse400::class, 401 => ListCustomerResponse401::class, 404 => ListCustomerResponse404::class, 422 => ListCustomerResponse422::class, 500 => ListCustomerResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateCustomerBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CustomerSingleResourceResponse {
        /** @var CustomerSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/customers',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => CustomerSingleResourceResponse::class, 400 => CreateCustomerResponse400::class, 401 => CreateCustomerResponse401::class, 404 => CreateCustomerResponse404::class, 422 => CreateCustomerResponse422::class, 500 => CreateCustomerResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCustomerId(
        string $customer_id,
        DeleteCustomersBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/customers/{customer_id}',
            path: new UriParams(['customer_id' => $customer_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => DeleteCustomersResponse400::class, 401 => DeleteCustomersResponse401::class, 404 => DeleteCustomersResponse404::class, 422 => DeleteCustomersResponse422::class, 500 => DeleteCustomersResponse500::class],
            connector: self::connection($connector),
        );
    }

    public static function getByCustomerId(
        string $customer_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CustomerSingleResourceResponse {
        /** @var CustomerSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/customers/{customer_id}',
            path: new UriParams(['customer_id' => $customer_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CustomerSingleResourceResponse::class, 400 => GetCustomersResponse400::class, 401 => GetCustomersResponse401::class, 404 => GetCustomersResponse404::class, 422 => GetCustomersResponse422::class, 500 => GetCustomersResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByCustomerId(
        string $customer_id,
        UpdateCustomersBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CustomerSingleResourceResponse {
        /** @var CustomerSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/customers/{customer_id}',
            path: new UriParams(['customer_id' => $customer_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CustomerSingleResourceResponse::class, 400 => UpdateCustomersResponse400::class, 401 => UpdateCustomersResponse401::class, 404 => UpdateCustomersResponse404::class, 422 => UpdateCustomersResponse422::class, 500 => UpdateCustomersResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
