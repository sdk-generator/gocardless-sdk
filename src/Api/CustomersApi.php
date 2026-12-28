<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{CustomerMultiResourceResponse, CustomerSingleResourceResponse};
use \GoCardlessSDK\DTOs\Customers\Post;
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\{Delete, Put};
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\Delete\{
    Response400 as DeleteResponse400, Response401 as DeleteResponse401, Response404 as DeleteResponse404, Response422 as
    DeleteResponse422, Response500 as DeleteResponse500
};
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response404 as PutResponse404, Response422 as
    PutResponse422, Response500 as PutResponse500
};
use \GoCardlessSDK\DTOs\Customers\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\Customers\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\Customers\{Get as CustomersGet, Post as CustomersPost};
use \GoCardlessSDK\Headers\Customers\ByCustomerId\{
    Delete as ByCustomerIdDelete, Get as ByCustomerIdGet, Put as ByCustomerIdPut
};
use \GoCardlessSDK\Query\Customers\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomersApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        CustomersGet $headers = new CustomersGet(),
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
            responses: [200 => CustomerMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        CustomersPost $headers = new CustomersPost(),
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
            responses: [201 => CustomerSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCustomerId(
        string $customer_id,
        Delete|null $body = null,
        ByCustomerIdDelete $headers = new ByCustomerIdDelete(),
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
            responses: [204 => null, 400 => DeleteResponse400::class, 401 => DeleteResponse401::class, 404 => DeleteResponse404::class, 422 => DeleteResponse422::class, 500 => DeleteResponse500::class],
            connector: self::connection($connector),
        );
    }

    public static function getByCustomerId(
        string $customer_id,
        ByCustomerIdGet $headers = new ByCustomerIdGet(),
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
            responses: [200 => CustomerSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByCustomerId(
        string $customer_id,
        Put|null $body = null,
        ByCustomerIdPut $headers = new ByCustomerIdPut(),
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
            responses: [200 => CustomerSingleResourceResponse::class, 400 => PutResponse400::class, 401 => PutResponse401::class, 404 => PutResponse404::class, 422 => PutResponse422::class, 500 => PutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
