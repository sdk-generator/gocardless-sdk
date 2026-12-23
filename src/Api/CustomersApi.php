<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{CustomerMultiResourceResponse, CustomerSingleResourceResponse};
use \GoCardlessSDK\DTOs\Customers\Post;
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\{Delete, Put};
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\Delete\{
    Response400 as Response4003, Response401 as Response4013, Response404 as Response4043, Response422 as Response4223,
    Response500 as Response5003
};
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\Get\{
    Response400 as Response4004, Response401 as Response4014, Response404 as Response4044, Response422 as Response4224,
    Response500 as Response5004
};
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\Put\{
    Response400 as Response4005, Response401 as Response4015, Response404 as Response4045, Response422 as Response4225,
    Response500 as Response5005
};
use \GoCardlessSDK\DTOs\Customers\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\Customers\Post\{
    Response400 as Response4002, Response401 as Response4012, Response404 as Response4042, Response422 as Response4222,
    Response500 as Response5002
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
            responses: [200 => CustomerMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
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
            responses: [201 => CustomerSingleResourceResponse::class, 400 => Response4002::class, 401 => Response4012::class, 404 => Response4042::class, 422 => Response4222::class, 500 => Response5002::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCustomerId(
        string $customer_id,
        Delete|null $body = null,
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
            responses: [204 => null, 400 => Response4003::class, 401 => Response4013::class, 404 => Response4043::class, 422 => Response4223::class, 500 => Response5003::class],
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
            responses: [200 => CustomerSingleResourceResponse::class, 400 => Response4004::class, 401 => Response4014::class, 404 => Response4044::class, 422 => Response4224::class, 500 => Response5004::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByCustomerId(
        string $customer_id,
        Put|null $body = null,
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
            responses: [200 => CustomerSingleResourceResponse::class, 400 => Response4005::class, 401 => Response4015::class, 404 => Response4045::class, 422 => Response4225::class, 500 => Response5005::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
