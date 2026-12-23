<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CustomerSingleResourceResponse, DateOfBirthCustomerBody, DateOfBirthCustomerResponse400,
    DateOfBirthCustomerResponse401, DateOfBirthCustomerResponse404, DateOfBirthCustomerResponse422,
    DateOfBirthCustomerResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomersDateOfBirthApi extends GoCardlessSDK
{
    public static function postByCustomerId(
        string $customer_id,
        DateOfBirthCustomerBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => CustomerSingleResourceResponse::class, 201 => CustomerSingleResourceResponse::class, 400 => DateOfBirthCustomerResponse400::class, 401 => DateOfBirthCustomerResponse401::class, 404 => DateOfBirthCustomerResponse404::class, 422 => DateOfBirthCustomerResponse422::class, 500 => DateOfBirthCustomerResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
