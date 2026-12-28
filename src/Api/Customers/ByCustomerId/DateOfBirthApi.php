<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\Customers\ByCustomerId;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\CustomerSingleResourceResponse;
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\DateOfBirth\Post;
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\DateOfBirth\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\Customers\ByCustomerId\DateOfBirth\Post as DateOfBirthPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DateOfBirthApi extends GoCardlessSDK
{
    public static function postByCustomerId(
        string $customer_id,
        Post|null $body = null,
        DateOfBirthPost $headers = new DateOfBirthPost(),
        ?Connector $connector = null,
    ): CustomerSingleResourceResponse {
        /** @var CustomerSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/customers/{customer_id}/date_of_birth',
            path: new UriParams(['customer_id' => $customer_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CustomerSingleResourceResponse::class, 201 => CustomerSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
